<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        try {
            Log::info('Items list accessed', [
                'user_id' => auth()->id(),
                'filters' => [
                    'search' => $request->search ?? null,
                    'category' => $request->category ?? null,
                    'availability' => $request->availability ?? null,
                ],
            ]);

            $query = Item::query();
            
            // Filter by category
            if ($request->has('category') && $request->category != '') {
                $query->where('category', $request->category);
            }
            
            // Filter by availability
            if ($request->has('availability') && $request->availability !== '') {
                $query->where('is_available', $request->availability);
            }
            
            // Search by item code or name
            if ($request->has('search') && $request->search != '') {
                $query->where(function($q) use ($request) {
                    $q->where('item_code', 'like', "%{$request->search}%")
                      ->orWhere('name', 'like', "%{$request->search}%")
                      ->orWhere('description', 'like', "%{$request->search}%");
                });
            }
            
            $items = $query->orderBy('category')
                          ->orderBy('name')
                          ->paginate(15)
                          ->appends($request->query());
            
            return view('items.index', compact('items'));
            
        } catch (\Exception $e) {
            Log::error('Item Index Error: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Unable to load items.');
        }
    }

    public function create()
    {
        Log::info('Item creation form accessed', [
            'user_id' => auth()->id(),
            'email' => auth()->user()->email,
        ]);

        return view('items.create');
    }

    public function store(Request $request)
    {
        // Use DB transaction to ensure atomicity
        return DB::transaction(function () use ($request) {
            try {
                Log::info('Item creation initiated', [
                    'user_id' => auth()->id(),
                    'item_name' => $request->name,
                    'category' => $request->category,
                    'unit_of_measure' => $request->unit_of_measure,
                ]);

                $validated = $request->validate([
                    'name' => 'required|string|max:255',
                    'description' => 'nullable|string|max:1000',
                    'category' => 'required|in:canned_goods,fresh_produce,dairy,grains,protein,beverages,snacks,condiments,other',
                    'unit_of_measure' => 'required|string|max:50',
                ], [
                    'name.required' => 'Item name is required.',
                    'category.required' => 'Please select a category.',
                    'category.in' => 'Invalid category selected.',
                    'unit_of_measure.required' => 'Please select a unit of measure.',
                ]);
                
                Log::info('Validation passed', ['validated_data' => $validated]);
                
                // Generate unique item code with database lock
                $category = strtoupper(substr($validated['category'], 0, 4));
                
                Log::info('Starting item code generation', [
                    'category' => $category,
                    'category_prefix' => $validated['category'],
                ]);
                
                // Get ALL items (including soft-deleted) to find highest number
                $result = DB::select("
                    SELECT item_code 
                    FROM items 
                    WHERE item_code LIKE ? 
                    ORDER BY CAST(SUBSTRING(item_code, LENGTH(?) + 2) AS UNSIGNED) DESC 
                    LIMIT 1
                ", [$category . '-%', $category]);
                
                $newNumber = 1;
                if (!empty($result)) {
                    $lastCode = $result[0]->item_code;
                    Log::info('Last item code found', ['last_code' => $lastCode]);
                    
                    // Extract the number (e.g., "BEVE-001" -> "001" -> 1)
                    $parts = explode('-', $lastCode);
                    if (count($parts) === 2) {
                        $lastNumber = intval($parts[1]);
                        $newNumber = $lastNumber + 1;
                    }
                } else {
                    Log::info('No existing items for this category');
                }
                
                // Generate the new code
                $itemCode = $category . '-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
                
                // Double-check it doesn't exist (including soft-deleted items)
                $checkExists = DB::select("SELECT COUNT(*) as count FROM items WHERE item_code = ?", [$itemCode]);
                $exists = $checkExists[0]->count > 0;
                
                Log::info('Final code check', [
                    'generated_code' => $itemCode,
                    'exists' => $exists,
                    'new_number' => $newNumber,
                ]);
                
                // If it exists somehow, try the next 100 numbers
                if ($exists) {
                    for ($i = $newNumber + 1; $i <= $newNumber + 100; $i++) {
                        $testCode = $category . '-' . str_pad($i, 3, '0', STR_PAD_LEFT);
                        $checkExists = DB::select("SELECT COUNT(*) as count FROM items WHERE item_code = ?", [$testCode]);
                        if ($checkExists[0]->count == 0) {
                            $itemCode = $testCode;
                            $exists = false;
                            Log::info('Found available code', ['code' => $itemCode]);
                            break;
                        }
                    }
                }
                
                if ($exists) {
                    throw new \Exception('Unable to generate unique item code');
                }
                
                $validated['item_code'] = $itemCode;
                $validated['is_available'] = true;
                
                Log::info('Creating item with code', ['item_code' => $itemCode]);
                
                $item = Item::create($validated);
            
                
                Log::info('Item created in database', [
                    'item_id' => $item->id,
                    'item_code' => $item->item_code,
                ]);
                
                // Log activity
                try {
                    AuditLog::logActivity(
                        'create',
                        "Created new item: {$item->name} ({$item->item_code})",
                        'Item',
                        $item->id,
                        null,
                        $item->toArray()
                    );
                } catch (\Exception $auditError) {
                    Log::warning('Audit log failed', [
                        'error' => $auditError->getMessage(),
                    ]);
                }
                
                Log::info('Item created successfully', [
                    'item_code' => $item->item_code,
                    'item_name' => $item->name,
                    'user_id' => auth()->id(),
                ]);
                
                return redirect()->route('items.index')
                    ->with('success', "Item '{$item->name}' created successfully!");
                    
            } catch (\Illuminate\Validation\ValidationException $e) {
                Log::warning('Item validation failed', [
                    'errors' => $e->errors(),
                    'input' => $request->all(),
                    'user_id' => auth()->id(),
                ]);
                return back()->withErrors($e->errors())->withInput();
            } catch (\Exception $e) {
                Log::error('Item Store Error: ' . $e->getMessage(), [
                    'user_id' => auth()->id(),
                    'input' => $request->all(),
                    'trace' => $e->getTraceAsString(),
                    'line' => $e->getLine(),
                    'file' => $e->getFile(),
                ]);
                return back()->with('error', 'Failed to create item: ' . $e->getMessage())->withInput();
            }
        });
    }

    public function show(Item $item)
    {
        try {
            Log::info('Item details viewed', [
                'item_code' => $item->item_code,
                'item_name' => $item->name,
                'user_id' => auth()->id(),
            ]);

            $item->load(['distributionItems.distribution.beneficiary']);
            
            return view('items.show', compact('item'));
            
        } catch (\Exception $e) {
            Log::error('Item Show Error: ' . $e->getMessage(), [
                'item_id' => $item->id ?? null,
                'user_id' => auth()->id(),
            ]);
            return back()->with('error', 'Unable to load item details.');
        }
    }

    public function edit(Item $item)
    {
        Log::info('Item edit form accessed', [
            'item_code' => $item->item_code,
            'item_name' => $item->name,
            'user_id' => auth()->id(),
        ]);

        return view('items.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        try {
            Log::info('Item update initiated', [
                'item_code' => $item->item_code,
                'item_name' => $item->name,
                'user_id' => auth()->id(),
            ]);

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
                'category' => 'required|in:canned_goods,fresh_produce,dairy,grains,protein,beverages,snacks,condiments,other',
                'unit_of_measure' => 'required|string|max:50',
                'is_available' => 'required|boolean',
            ], [
                'name.required' => 'Item name is required.',
                'category.required' => 'Please select a category.',
                'unit_of_measure.required' => 'Please select a unit of measure.',
                'is_available.required' => 'Please select availability status.',
            ]);
            
            $oldValues = $item->toArray();
            $item->update($validated);
            
            // Log activity with details of what changed
            $changes = [];
            foreach ($validated as $key => $value) {
                if ($oldValues[$key] != $value) {
                    $changes[$key] = [
                        'old' => $oldValues[$key],
                        'new' => $value
                    ];
                }
            }
            
            AuditLog::logActivity(
                'update',
                "Updated item: {$item->name} ({$item->item_code})",
                'Item',
                $item->id,
                $oldValues,
                $item->toArray()
            );
            
            Log::info('Item updated successfully', [
                'item_code' => $item->item_code,
                'changes' => $changes,
                'user_id' => auth()->id(),
            ]);
            
            return redirect()->route('items.index')
                ->with('success', "Item '{$item->name}' updated successfully!");
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Item update validation failed', [
                'item_code' => $item->item_code,
                'errors' => $e->errors(),
                'user_id' => auth()->id(),
            ]);
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Item Update Error: ' . $e->getMessage(), [
                'item_code' => $item->item_code ?? null,
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Failed to update item. Please try again.')->withInput();
        }
    }

    public function destroy(Item $item)
    {
        try {
            Log::warning('Item deletion initiated', [
                'item_code' => $item->item_code,
                'item_name' => $item->name,
                'distribution_count' => $item->distributionItems->count(),
                'user_id' => auth()->id(),
            ]);

            // Check if item has been used in distributions
            $distributionCount = $item->distributionItems()->count();
            if ($distributionCount > 0) {
                Log::warning('Attempted to delete item with distribution history', [
                    'item_code' => $item->item_code,
                    'distribution_count' => $distributionCount,
                    'user_id' => auth()->id(),
                ]);
                
                return back()->with('warning', 
                    "Cannot delete '{$item->name}' because it has been used in {$distributionCount} distribution(s). " .
                    "You can mark it as unavailable instead."
                );
            }
            
            $itemName = $item->name;
            $itemCode = $item->item_code;
            
            // Log before deletion
            AuditLog::logActivity(
                'delete',
                "Deleted item: {$itemName} ({$itemCode})",
                'Item',
                $item->id,
                $item->toArray(),
                null
            );
            
            $item->delete();
            
            Log::info('Item deleted successfully', [
                'item_code' => $itemCode,
                'item_name' => $itemName,
                'user_id' => auth()->id(),
            ]);
            
            return redirect()->route('items.index')
                ->with('success', "Item '{$itemName}' deleted successfully!");
                
        } catch (\Exception $e) {
            Log::error('Item Delete Error: ' . $e->getMessage(), [
                'item_code' => $item->item_code ?? null,
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Failed to delete item. Please try again.');
        }
    }
}