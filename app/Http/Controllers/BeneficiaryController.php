<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BeneficiaryController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Beneficiary::with('registeredBy');
            
            // Search functionality
            if ($request->has('search') && $request->search != '') {
                $query->search($request->search);
            }
            
            // Filter by status
            if ($request->has('status') && $request->status != '') {
                $query->where('status', $request->status);
            }
            
            $beneficiaries = $query->orderBy('created_at', 'desc')->paginate(10);
            
            return view('beneficiaries.index', compact('beneficiaries'));
            
        } catch (\Exception $e) {
            Log::error('Beneficiary Index Error: ' . $e->getMessage());
            return back()->with('error', 'Unable to load beneficiaries.');
        }
    }

    public function create()
    {
        return view('beneficiaries.create');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                // Personal Information
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'middle_name' => 'nullable|string|max:255',
                'date_of_birth' => 'nullable|date',
                'gender' => 'nullable|in:male,female,other',
                'contact_number' => 'required|string|size:11|regex:/^09[0-9]{9}$/',
                'email' => 'nullable|email|max:255',
                
                // Address Information
                'address' => 'required|string',
                'city' => 'required|string|max:255',
                'barangay' => 'nullable|string|max:255',
                'postal_code' => 'nullable|string|max:10',
                
                // Household Information
                'household_size' => 'required|integer|min:1',
                'household_members' => 'nullable|string',
                'monthly_income' => 'nullable|numeric|min:0',
                'employment_status' => 'nullable|string',
                
                // Status Fields
                'pwd_status' => 'nullable|boolean',
                'senior_citizen_status' => 'nullable|boolean',
                'solo_parent_status' => 'nullable|boolean',
                'status' => 'required|in:active,inactive',
                
                // Additional Information
                'dietary_restrictions' => 'nullable|string',
                'special_needs' => 'nullable|string',
                'notes' => 'nullable|string',
            ], [
                'contact_number.size' => 'The contact number must be exactly 11 digits.',
                'contact_number.regex' => 'The contact number must be a valid Philippine mobile number (09XXXXXXXXX).',
            ]);
            
            // Generate beneficiary ID
            $lastBeneficiary = Beneficiary::latest('id')->first();
            $newId = $lastBeneficiary ? intval(substr($lastBeneficiary->beneficiary_id, 4)) + 1 : 1;
            $beneficiaryId = 'BEN-' . str_pad($newId, 3, '0', STR_PAD_LEFT);
            
            // Create beneficiary with ALL fields
            $beneficiary = Beneficiary::create([
                'beneficiary_id' => $beneficiaryId,
                
                // Personal Information
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'middle_name' => $validated['middle_name'] ?? null,
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'contact_number' => $validated['contact_number'],
                'email' => $validated['email'] ?? null,
                
                // Address Information
                'address' => $validated['address'],
                'city' => $validated['city'],
                'barangay' => $validated['barangay'] ?? null,
                'postal_code' => $validated['postal_code'] ?? null,
                
                // Household Information
                'household_size' => $validated['household_size'],
                'household_members' => $validated['household_members'] ?? null,
                'monthly_income' => $validated['monthly_income'] ?? null,
                'employment_status' => $validated['employment_status'] ?? null,
                
                // Status Fields
                'pwd_status' => isset($validated['pwd_status']) ? (bool)$validated['pwd_status'] : false,
                'senior_citizen_status' => isset($validated['senior_citizen_status']) ? (bool)$validated['senior_citizen_status'] : false,
                'solo_parent_status' => isset($validated['solo_parent_status']) ? (bool)$validated['solo_parent_status'] : false,
                'status' => $validated['status'],
                
                // Additional Information
                'dietary_restrictions' => $validated['dietary_restrictions'] ?? null,
                'special_needs' => $validated['special_needs'] ?? null,
                'notes' => $validated['notes'] ?? null,
                
                'registered_by' => auth()->id(),
            ]);
            
            // Log activity
            AuditLog::logActivity(
                'create',
                "Created new beneficiary: {$beneficiary->full_name}",
                'Beneficiary',
                $beneficiary->id,
                null,
                $beneficiary->toArray()
            );
            
            return redirect()->route('beneficiaries.show', $beneficiary)
                ->with('success', 'Beneficiary registered successfully!');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error:', $e->errors());
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Beneficiary Store Error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return back()->with('error', 'Failed to register beneficiary: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Beneficiary $beneficiary)
    {
        try {
            $beneficiary->load(['distributions.distributionItems.item', 'distributions.distributedBy']);
            
            return view('beneficiaries.show', compact('beneficiary'));
            
        } catch (\Exception $e) {
            Log::error('Beneficiary Show Error: ' . $e->getMessage());
            return back()->with('error', 'Unable to load beneficiary details.');
        }
    }

    public function edit(Beneficiary $beneficiary)
    {
        return view('beneficiaries.edit', compact('beneficiary'));
    }

    public function update(Request $request, Beneficiary $beneficiary)
    {
        try {
            $validated = $request->validate([
                // Personal Information
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'middle_name' => 'nullable|string|max:255',
                'date_of_birth' => 'nullable|date',
                'gender' => 'nullable|in:male,female,other',
                'contact_number' => 'required|string|size:11|regex:/^09[0-9]{9}$/',
                'email' => 'nullable|email|max:255',
                
                // Address Information
                'address' => 'required|string',
                'city' => 'required|string|max:255',
                'barangay' => 'nullable|string|max:255',
                'postal_code' => 'nullable|string|max:10',
                
                // Household Information
                'household_size' => 'required|integer|min:1',
                'household_members' => 'nullable|string',
                'monthly_income' => 'nullable|numeric|min:0',
                'employment_status' => 'nullable|string',
                
                // Status Fields
                'pwd_status' => 'nullable|boolean',
                'senior_citizen_status' => 'nullable|boolean',
                'solo_parent_status' => 'nullable|boolean',
                'status' => 'required|in:active,inactive,suspended',
                
                // Additional Information
                'dietary_restrictions' => 'nullable|string',
                'special_needs' => 'nullable|string',
                'notes' => 'nullable|string',
            ], [
                'contact_number.size' => 'The contact number must be exactly 11 digits.',
                'contact_number.regex' => 'The contact number must be a valid Philippine mobile number (09XXXXXXXXX).',
            ]);
            
            $oldValues = $beneficiary->toArray();
            
            // Update beneficiary with ALL fields
            $beneficiary->update([
                // Personal Information
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'middle_name' => $validated['middle_name'] ?? null,
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'contact_number' => $validated['contact_number'],
                'email' => $validated['email'] ?? null,
                
                // Address Information
                'address' => $validated['address'],
                'city' => $validated['city'],
                'barangay' => $validated['barangay'] ?? null,
                'postal_code' => $validated['postal_code'] ?? null,
                
                // Household Information
                'household_size' => $validated['household_size'],
                'household_members' => $validated['household_members'] ?? null,
                'monthly_income' => $validated['monthly_income'] ?? null,
                'employment_status' => $validated['employment_status'] ?? null,
                
                // Status Fields
                'pwd_status' => isset($validated['pwd_status']) ? (bool)$validated['pwd_status'] : false,
                'senior_citizen_status' => isset($validated['senior_citizen_status']) ? (bool)$validated['senior_citizen_status'] : false,
                'solo_parent_status' => isset($validated['solo_parent_status']) ? (bool)$validated['solo_parent_status'] : false,
                'status' => $validated['status'],
                
                // Additional Information
                'dietary_restrictions' => $validated['dietary_restrictions'] ?? null,
                'special_needs' => $validated['special_needs'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);
            
            // Log activity
            AuditLog::logActivity(
                'update',
                "Updated beneficiary: {$beneficiary->full_name}",
                'Beneficiary',
                $beneficiary->id,
                $oldValues,
                $beneficiary->fresh()->toArray()
            );
            
            return redirect()->route('beneficiaries.show', $beneficiary)
                ->with('success', 'Beneficiary updated successfully!');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Beneficiary Update Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to update beneficiary. Please try again.')->withInput();
        }
    }

    public function destroy(Beneficiary $beneficiary)
{
    try {
        // Check if beneficiary has distributions
        if ($beneficiary->distributions()->count() > 0) {
            return back()->with('error', 
                'Cannot delete beneficiary with existing distribution records. ' .
                'Please archive the beneficiary instead or contact an administrator.'
            );
        }

        $beneficiaryName = $beneficiary->full_name;
        $beneficiary->delete();
        
        AuditLog::logActivity(
            'delete',
            "Deleted beneficiary: {$beneficiaryName}",
            'Beneficiary',
            $beneficiary->id,
            $beneficiary->toArray(),
            null
        );
        
        return redirect()->route('beneficiaries.index')
            ->with('success', 'Beneficiary deleted successfully!');
            
    } catch (\Illuminate\Database\QueryException $e) {
        // Handle database constraint violations
        Log::error('Beneficiary Delete Error - Database Constraint: ' . $e->getMessage());
        return back()->with('error', 
            'Cannot delete this beneficiary because they have related records in the system. ' .
            'Please contact your administrator.'
        );
    } catch (\Exception $e) {
        Log::error('Beneficiary Delete Error: ' . $e->getMessage());
        return back()->with('error', 
            'An unexpected error occurred while deleting the beneficiary. Please try again.'
        );
    }
}
}