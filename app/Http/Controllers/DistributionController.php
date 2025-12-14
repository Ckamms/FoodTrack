<?php

namespace App\Http\Controllers;

use App\Models\Distribution;
use App\Models\DistributionItem;
use App\Models\Beneficiary;
use App\Models\Item;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DistributionController extends Controller
{
    public function index(Request $request)
    {
        try {
            Log::info('Distribution list accessed', [
                'user_id' => auth()->id(),
                'email' => auth()->user()->email,
                'ip_address' => $request->ip(),
                'status_filter' => $request->status ?? null,
                'start_date' => $request->start_date ?? null,
                'end_date' => $request->end_date ?? null,
            ]);

            $query = Distribution::with(['beneficiary', 'distributedBy']);
            
            if ($request->has('status') && $request->status != '') {
                $query->where('status', $request->status);
            }
            
            if ($request->has('start_date') && $request->start_date != '') {
                $query->whereDate('distribution_date', '>=', $request->start_date);
            }
            if ($request->has('end_date') && $request->end_date != '') {
                $query->whereDate('distribution_date', '<=', $request->end_date);
            }
            
            $distributions = $query->orderBy('distribution_date', 'desc')
                ->orderBy('created_at', 'desc')
                ->paginate(15);
            
            return view('distributions.index', compact('distributions'));
            
        } catch (\Exception $e) {
            Log::error('Distribution Index Error: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Unable to load distributions.');
        }
    }

    public function create()
    {
        Log::info('Distribution creation form accessed', [
            'user_id' => auth()->id(),
            'email' => auth()->user()->email,
            'ip_address' => request()->ip(),
        ]);

        // Get ALL beneficiaries (both active and inactive)
        // Backend validation will block inactive ones
        $beneficiaries = Beneficiary::orderBy('first_name')
            ->orderBy('last_name')
            ->get();
        
        $items = Item::available()->orderBy('category')->orderBy('name')->get();
        
        return view('distributions.create', compact('beneficiaries', 'items'));
    }

    public function store(Request $request)
    {
        try {
            Log::info('Distribution creation initiated', [
                'user_id' => auth()->id(),
                'email' => auth()->user()->email,
                'ip_address' => $request->ip(),
                'beneficiary_id' => $request->beneficiary_id,
                'items_count' => is_array($request->items) ? count($request->items) : 0,
            ]);

            $validated = $request->validate([
                'beneficiary_id' => 'required|exists:beneficiaries,id',
                'distribution_date' => 'required|date',
                'notes' => 'nullable|string',
                'status' => 'required|in:completed,pending,cancelled',
                'items' => 'required|array|min:1',
                'items.*.item_id' => 'required|exists:items,id',
                'items.*.quantity' => 'required|numeric|min:0.01',
                'items.*.unit' => 'required|string',
            ], [
                'items.required' => 'Please add at least one item to the distribution.',
                'items.*.item_id.required' => 'Please select an item.',
                'items.*.quantity.required' => 'Please enter a quantity for all items.',
                'items.*.quantity.min' => 'Quantity must be greater than 0.',
            ]);
            
            //Block distributions to inactive beneficiaries
            $beneficiary = Beneficiary::findOrFail($validated['beneficiary_id']);
            if ($beneficiary->status !== 'active') {
                Log::warning('Distribution blocked for inactive beneficiary', [
                    'beneficiary_id' => $beneficiary->beneficiary_id,
                    'beneficiary_name' => $beneficiary->full_name,
                    'beneficiary_status' => $beneficiary->status,
                    'user_id' => auth()->id(),
                ]);
                
                return back()
                    ->with('error', "Cannot create distribution. Beneficiary '{$beneficiary->full_name}' is currently {$beneficiary->status}. Please activate the beneficiary first.")
                    ->withInput();
            }
            
            // Check if items are available
            foreach ($validated['items'] as $itemData) {
                $item = Item::find($itemData['item_id']);
                if (!$item) {
                    return back()
                        ->with('error', 'One or more selected items do not exist.')
                        ->withInput();
                }
                
                // Check if item is available
                if (!$item->is_available) {
                    return back()
                        ->with('error', "Item '{$item->name}' is not available for distribution.")
                        ->withInput();
                }
            }
            
            DB::beginTransaction();
            
            // Generate unique distribution code
            $year = date('Y');
            $timestamp = now()->format('His');
            $random = rand(10, 99);
            $distributionCode = "DIST-{$year}-{$timestamp}{$random}";
            
            $counter = 1;
            while (Distribution::where('distribution_code', $distributionCode)->exists()) {
                $distributionCode = "DIST-{$year}-{$timestamp}{$random}-{$counter}";
                $counter++;
            }
            
            $distribution = Distribution::create([
                'distribution_code' => $distributionCode,
                'beneficiary_id' => $validated['beneficiary_id'],
                'distribution_date' => $validated['distribution_date'],
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
                'distributed_by' => auth()->id(),
            ]);
            
            foreach ($validated['items'] as $itemData) {
                DistributionItem::create([
                    'distribution_id' => $distribution->id,
                    'item_id' => $itemData['item_id'],
                    'quantity' => $itemData['quantity'],
                    'unit' => $itemData['unit'],
                    'notes' => null,
                ]);
            }
            
            AuditLog::logActivity(
                'create',
                "Recorded new distribution: {$distribution->distribution_code}",
                'Distribution',
                $distribution->id,
                null,
                $distribution->toArray()
            );
            
            DB::commit();
            
            Log::info('Distribution created successfully', [
                'distribution_code' => $distribution->distribution_code,
                'beneficiary_id' => $distribution->beneficiary_id,
                'items_count' => count($validated['items']),
                'user_id' => auth()->id(),
            ]);
            
            return redirect()->route('distributions.index')
                ->with('success', 'Distribution recorded successfully!');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            Log::warning('Distribution validation failed', [
                'errors' => $e->errors(),
                'user_id' => auth()->id(),
            ]);
            return back()->withErrors($e->errors())->withInput();
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            Log::error('Distribution Store Error - Database: ' . $e->getMessage());
            return back()
                ->with('error', 'Database error occurred. Please check your data and try again.')
                ->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Distribution Store Error: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()
                ->with('error', 'An unexpected error occurred. Please try again or contact support.')
                ->withInput();
        }
    }

    public function show(Distribution $distribution)
    {
        try {
            Log::info('Distribution details viewed', [
                'distribution_code' => $distribution->distribution_code,
                'beneficiary_name' => $distribution->beneficiary->full_name ?? 'N/A',
                'user_id' => auth()->id(),
                'ip_address' => request()->ip(),
            ]);

            $distribution->load([
                'beneficiary',
                'distributedBy',
                'distributionItems.item',
                'cancelledBy'
            ]);
            
            return view('distributions.show', compact('distribution'));
            
        } catch (\Exception $e) {
            Log::error('Distribution Show Error: ' . $e->getMessage(), [
                'distribution_id' => $distribution->id,
                'user_id' => auth()->id(),
            ]);
            return back()->with('error', 'Unable to load distribution details.');
        }
    }

    public function edit(Distribution $distribution)
    {
        Log::info('Distribution edit form accessed', [
            'distribution_code' => $distribution->distribution_code,
            'user_id' => auth()->id(),
            'ip_address' => request()->ip(),
        ]);

        if ($distribution->status === 'cancelled') {
            Log::warning('Attempt to edit cancelled distribution', [
                'distribution_code' => $distribution->distribution_code,
                'user_id' => auth()->id(),
            ]);
            return back()->with('error', 'Cannot edit cancelled distribution.');
        }
        
        // Get ALL beneficiaries (both active and inactive)
        // Backend validation will block inactive ones
        $beneficiaries = Beneficiary::orderBy('first_name')
            ->orderBy('last_name')
            ->get();
        
        $items = Item::available()->orderBy('category')->orderBy('name')->get();
        $distribution->load('distributionItems.item');
        
        return view('distributions.edit', compact('distribution', 'beneficiaries', 'items'));
    }

    public function update(Request $request, Distribution $distribution)
    {
        try {
            Log::info('Distribution update initiated', [
                'distribution_code' => $distribution->distribution_code,
                'user_id' => auth()->id(),
                'email' => auth()->user()->email,
                'ip_address' => $request->ip(),
            ]);

            if ($distribution->status === 'cancelled') {
                return back()->with('error', 'Cannot update cancelled distribution.');
            }
            
            $validated = $request->validate([
                'beneficiary_id' => 'required|exists:beneficiaries,id',
                'distribution_date' => 'required|date',
                'status' => 'required|in:completed,pending',
                'notes' => 'nullable|string',
                'items' => 'required|array|min:1',
                'items.*.item_id' => 'required|exists:items,id',
                'items.*.quantity' => 'required|numeric|min:0.01',
                'items.*.unit' => 'required|string',
            ], [
                'items.required' => 'Please add at least one item to the distribution.',
                'items.*.item_id.required' => 'Please select an item.',
                'items.*.quantity.required' => 'Please enter a quantity for all items.',
                'items.*.quantity.min' => 'Quantity must be greater than 0.',
            ]);
            
            // CRITICAL FIX: Block updates that change to inactive beneficiary
            $beneficiary = Beneficiary::findOrFail($validated['beneficiary_id']);
            if ($beneficiary->status !== 'active') {
                Log::warning('Distribution update blocked for inactive beneficiary', [
                    'distribution_code' => $distribution->distribution_code,
                    'beneficiary_id' => $beneficiary->beneficiary_id,
                    'beneficiary_name' => $beneficiary->full_name,
                    'beneficiary_status' => $beneficiary->status,
                    'user_id' => auth()->id(),
                ]);
                
                return back()
                    ->with('error', "Cannot update distribution. Beneficiary '{$beneficiary->full_name}' is currently {$beneficiary->status}. Please activate the beneficiary first.")
                    ->withInput();
            }
            
            DB::beginTransaction();
            
            $oldValues = $distribution->toArray();
            
            $distribution->update([
                'beneficiary_id' => $validated['beneficiary_id'],
                'distribution_date' => $validated['distribution_date'],
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
            ]);
            
            $distribution->distributionItems()->delete();
            
            foreach ($validated['items'] as $itemData) {
                DistributionItem::create([
                    'distribution_id' => $distribution->id,
                    'item_id' => $itemData['item_id'],
                    'quantity' => $itemData['quantity'],
                    'unit' => $itemData['unit'],
                    'notes' => null,
                ]);
            }
            
            AuditLog::logActivity(
                'update',
                "Updated distribution: {$distribution->distribution_code}",
                'Distribution',
                $distribution->id,
                $oldValues,
                $distribution->fresh()->toArray()
            );
            
            DB::commit();
            
            Log::info('Distribution updated successfully', [
                'distribution_code' => $distribution->distribution_code,
                'user_id' => auth()->id(),
            ]);
            
            return redirect()->route('distributions.show', $distribution)
                ->with('success', 'Distribution updated successfully!');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            Log::warning('Distribution update validation failed', [
                'distribution_code' => $distribution->distribution_code,
                'errors' => $e->errors(),
                'user_id' => auth()->id(),
            ]);
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Distribution Update Error: ' . $e->getMessage(), [
                'distribution_code' => $distribution->distribution_code,
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Failed to update distribution: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Distribution $distribution)
    {
        try {
            Log::warning('Distribution deletion initiated', [
                'distribution_code' => $distribution->distribution_code,
                'user_id' => auth()->id(),
                'email' => auth()->user()->email,
                'ip_address' => request()->ip(),
            ]);

            $distributionCode = $distribution->distribution_code;
            
            DB::beginTransaction();
            
            AuditLog::logActivity(
                'delete',
                "Deleted distribution: {$distributionCode}",
                'Distribution',
                $distribution->id,
                $distribution->toArray(),
                null
            );
            
            $distribution->delete();
            
            DB::commit();
            
            Log::info('Distribution deleted successfully', [
                'distribution_code' => $distributionCode,
                'user_id' => auth()->id(),
            ]);
            
            return redirect()->route('distributions.index')
                ->with('success', 'Distribution deleted successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Distribution Delete Error: ' . $e->getMessage(), [
                'distribution_code' => $distribution->distribution_code ?? 'N/A',
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Failed to delete distribution. Please try again.');
        }
    }
    
    public function cancel(Request $request, Distribution $distribution)
    {
        try {
            Log::warning('Distribution cancellation initiated', [
                'distribution_code' => $distribution->distribution_code,
                'user_id' => auth()->id(),
                'ip_address' => $request->ip(),
            ]);

            $validated = $request->validate([
                'cancellation_reason' => 'required|string|max:500',
            ]);
            
            $distribution->update([
                'status' => 'cancelled',
                'cancellation_reason' => $validated['cancellation_reason'],
                'cancelled_at' => now(),
                'cancelled_by' => auth()->id(),
            ]);
            
            AuditLog::logActivity(
                'cancel',
                "Cancelled distribution: {$distribution->distribution_code}",
                'Distribution',
                $distribution->id,
                null,
                ['reason' => $validated['cancellation_reason']]
            );
            
            Log::info('Distribution cancelled successfully', [
                'distribution_code' => $distribution->distribution_code,
                'reason' => $validated['cancellation_reason'],
                'user_id' => auth()->id(),
            ]);
            
            return redirect()->route('distributions.show', $distribution)
                ->with('success', 'Distribution cancelled successfully.');
                
        } catch (\Exception $e) {
            Log::error('Distribution Cancel Error: ' . $e->getMessage(), [
                'distribution_code' => $distribution->distribution_code ?? 'N/A',
                'user_id' => auth()->id(),
            ]);
            return back()->with('error', 'Failed to cancel distribution. Please try again.');
        }
    }
}