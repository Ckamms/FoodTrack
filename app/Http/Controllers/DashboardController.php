<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use App\Models\Distribution;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // Add timeout protection for slow queries
            set_time_limit(30); // 30 seconds max
            
            // Get statistics
            $totalBeneficiaries = Beneficiary::count();
            $activeBeneficiaries = Beneficiary::active()->count();
            $distributionsThisMonth = Distribution::thisMonth()->completed()->count();
            
            // Get recent distributions
            $recentDistributions = Distribution::with(['beneficiary', 'distributedBy'])
                ->recent(5)
                ->get();
            
            // Log the dashboard access
            AuditLog::logActivity(
                'view',
                'Accessed dashboard',
                'Dashboard',
                null
            );
            
            return view('dashboard', compact(
                'totalBeneficiaries',
                'activeBeneficiaries',
                'distributionsThisMonth',
                'recentDistributions'
            ));
            
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('Dashboard Database Error: ' . $e->getMessage());
            
            // Return view with error message but don't crash
            return view('dashboard', [
                'totalBeneficiaries' => 0,
                'activeBeneficiaries' => 0,
                'distributionsThisMonth' => 0,
                'recentDistributions' => collect([]),
            ])->with('error', 'Unable to load some dashboard data. Please refresh the page.');
            
        } catch (\Exception $e) {
            Log::error('Dashboard Error: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            // Fallback to safe defaults
            return view('dashboard', [
                'totalBeneficiaries' => 0,
                'activeBeneficiaries' => 0,
                'distributionsThisMonth' => 0,
                'recentDistributions' => collect([]),
            ])->with('error', 'An error occurred while loading the dashboard. Please try again.');
        }
    }
}