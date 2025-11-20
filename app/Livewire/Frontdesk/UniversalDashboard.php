<?php

namespace App\Livewire\Frontdesk;

use Livewire\Component;
use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\Charge;
use App\Models\Department;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\ChargeNotification;
use App\Traits\Auditable;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class UniversalDashboard extends Component
{
    use Auditable;
    
    public $showRfidModal = false;
    public $showManualEntry = false;
    public $rfid_code = '';
    public $family_search = '';
    public $selected_family_id = '';
    public $selected_member_id = '';
    public $member = null;
    public $description = '';
    public $price = '';
    public $charges = [];
    public $rfidNotFound = false;
    public $showFamilyDropdown = false;

    // NEW PROPERTIES FOR MULTI-STEP MODAL
    public $modalStep = 1; // 1 = family/member selection, 2 = charge details, 3 = success + recent charges
    public $selectedMemberForModal = null; // Store selected member for modal
    public $memberRestrictionStatus = null; // Store restriction info
    public $memberSpendingLimit = null; // Store spending limit info
    public $isRestricted = false; // Quick check for restriction

    // PROPERTIES FOR CONFIRMATION
    public $showConfirmationModal = false;
    public $confirmationType = '';
    public $tempChargeData = [];
    public $confirmationRfidCode = '';
    public $confirmationError = '';
    public $originalRfidCode = '';
    //Chart Data Properties
    public $chartMonthlyTransactions;
    public $chartDailyAmount;
    public $chartMonthlyTotal;
    public $chartTopFamilies;

    public Department $department;

    public function getChargesQuery()
    {
        return Charge::where('department_id', $this->department->id);
    }

    public function mount(Department $department)
    {
        if (Auth::user()->department_id !== $this->department->id) {
            abort(403, 'Unauthorized access to this department');
        }
        $this->department = $department;

        $this->loadDashboardData();
    }
    public function loadDashboardData()
{
    $now = Carbon::now();
    $currentMonth = $now->month;
    $currentYear = $now->year;

    // Initialize with empty collections if no data
    $this->chartMonthlyTransactions = collect();
    $this->chartDailyAmount = collect();
    $this->chartMonthlyTotal = collect();
    $this->chartTopFamilies = collect();

    // Chart 1: Monthly Transactions Count for this department
    $monthlyTransactions = Charge::selectRaw('MONTH(charge_datetime) as month, COUNT(*) as count')
        ->where('department_id', $this->department->id)
        ->whereYear('charge_datetime', $currentYear)
        ->groupBy('month')
        ->orderBy('month')
        ->get();

    if ($monthlyTransactions->isNotEmpty()) {
        $this->chartMonthlyTransactions = $monthlyTransactions->map(function ($item) {
            return [
                'month' => Carbon::create()->month($item->month)->format('M'),
                'count' => $item->count
            ];
        });
    }

    // Chart 2: Daily Amount for current month in this department
    $dailyAmount = Charge::selectRaw('DATE(charge_datetime) as date, SUM(price) as total')
        ->where('department_id', $this->department->id)
        ->whereYear('charge_datetime', $currentYear)
        ->whereMonth('charge_datetime', $currentMonth)
        ->groupBy('date')
        ->orderBy('date')
        ->get();

    if ($dailyAmount->isNotEmpty()) {
        $this->chartDailyAmount = $dailyAmount;
    }

    // Chart 3: Monthly Total Amount for this department
    $monthlyTotal = Charge::selectRaw('MONTH(charge_datetime) as month, SUM(price) as total')
        ->where('department_id', $this->department->id)
        ->whereYear('charge_datetime', $currentYear)
        ->groupBy('month')
        ->orderBy('month')
        ->get();

    if ($monthlyTotal->isNotEmpty()) {
        $this->chartMonthlyTotal = $monthlyTotal->map(function ($item) {
            return [
                'month' => Carbon::create()->month($item->month)->format('M'),
                'total' => $item->total
            ];
        });
    }

    // Chart 4: Top 5 Families with most charges in this department this month
    $topFamilies = Charge::join('families', 'charges.family_id', '=', 'families.id')
        ->select('families.family_name', DB::raw('COUNT(charges.id) as charge_count'))
        ->where('charges.department_id', $this->department->id)
        ->whereYear('charges.charge_datetime', $currentYear)
        ->whereMonth('charges.charge_datetime', $currentMonth)
        ->groupBy('families.id', 'families.family_name')
        ->orderByDesc('charge_count')
        ->limit(5)
        ->get();

    if ($topFamilies->isNotEmpty()) {
        $this->chartTopFamilies = $topFamilies;
    }
}

    public function openManualEntry()
    {
        $this->showRfidModal = false;
        $this->showManualEntry = true;
        $this->modalStep = 1; // Start at step 1
        $this->reset([
            'rfid_code',
            'family_search',
            'selected_family_id',
            'selected_member_id',
            'member',
            'selectedMemberForModal',
            'memberRestrictionStatus',
            'memberSpendingLimit',
            'isRestricted',
            'description',
            'price',
            'charges',
            'rfidNotFound'
        ]);
    }

    public function updatedFamilySearch()
    {
        $this->showFamilyDropdown = !empty($this->family_search);
        $this->selected_family_id = '';
        $this->selected_member_id = '';
        $this->selectedMemberForModal = null;
        $this->memberRestrictionStatus = null;
        $this->memberSpendingLimit = null;
        $this->isRestricted = false;
        $this->charges = [];
    }

    public function selectFamily($familyId, $familyName)
    {
        $this->selected_family_id = $familyId;
        $this->family_search = $familyName;
        $this->showFamilyDropdown = false;
        $this->selected_member_id = '';
        $this->selectedMemberForModal = null;
        $this->memberRestrictionStatus = null;
        $this->memberSpendingLimit = null;
        $this->isRestricted = false;
        $this->charges = [];
    }

    public function updatedRfidCode()
    {
        if (empty($this->rfid_code)) {
            return;
        }

        $this->member = FamilyMember::where('rfid_code', $this->rfid_code)->first();

        if (!$this->member) {
            $this->rfidNotFound = true;
            $this->charges = [];
            return;
        }

        $this->rfidNotFound = false;
        $this->showRfidModal = false;
        
        $this->originalRfidCode = $this->rfid_code;
        
        $this->loadCharges();
    }

    public function closeRfidNotFoundModal()
    {
        $this->rfidNotFound = false;
        $this->rfid_code = '';
    }

    public function resetToRfidScan()
    {
        $this->reset([
            'rfid_code',
            'family_search',
            'selected_family_id',
            'selected_member_id',
            'member',
            'selectedMemberForModal',
            'memberRestrictionStatus',
            'memberSpendingLimit',
            'isRestricted',
            'description',
            'price',
            'charges',
            'rfidNotFound',
            'modalStep'
        ]);
        $this->showRfidModal = true;
        $this->showManualEntry = false;
    }

    // NEW METHOD: Updated to handle modal step member selection
    public function updatedSelectedMemberId()
    {
        if (!$this->selected_member_id) {
            $this->selectedMemberForModal = null;
            $this->memberRestrictionStatus = null;
            $this->memberSpendingLimit = null;
            $this->isRestricted = false;
            return;
        }

        $this->selectedMemberForModal = FamilyMember::find($this->selected_member_id);
        
        if ($this->selectedMemberForModal) {
            // Check restriction and spending limit for this department
            $rule = $this->selectedMemberForModal->rules()
                ->where('department_id', $this->department->id)
                ->first();
            
            if ($rule) {
                $this->isRestricted = $rule->is_restricted;
                $this->memberRestrictionStatus = $rule->is_restricted ? 'Restricted' : 'Allowed';
                $this->memberSpendingLimit = $rule->spending_limit !== null 
                    ? '₱' . number_format($rule->spending_limit, 2) 
                    : 'None';
            } else {
                $this->isRestricted = false;
                $this->memberRestrictionStatus = 'Allowed';
                $this->memberSpendingLimit = 'None';
            }
        }
    }

    // NEW METHOD: Continue to charge details (Step 1 -> Step 2)
    public function continueToChargeDetails()
    {
        // Validate that family and member are selected
        if (!$this->selected_family_id || !$this->selected_member_id) {
            session()->flash('error', 'Please select both family and member before continuing.');
            return;
        }

        // Check if member is restricted
        if ($this->isRestricted) {
            session()->flash('error', 'This member is restricted from charging in this department.');
            return;
        }

        // Set member for the charge process
        $this->member = $this->selectedMemberForModal;
        
        // Move to step 2
        $this->modalStep = 2;
        
        // Load charges for display
        $this->loadCharges();
    }

    // UPDATED METHOD: Reset manual charge and close modal
    public function resetManualCharge()
    {
        // Reset all properties
        $this->reset([
            'description',
            'price',
            'tempChargeData',
            'confirmationRfidCode',
            'confirmationError',
            'family_search',
            'selected_family_id',
            'selected_member_id',
            'member',
            'selectedMemberForModal',
            'memberRestrictionStatus',
            'memberSpendingLimit',
            'isRestricted',
            'charges'
        ]);
        
        // Reset modal to initial state
        $this->modalStep = 1;
        $this->showManualEntry = false;
        $this->showConfirmationModal = false;
        
        // Clear any flash messages
        session()->forget(['success', 'error']);
    }

    // NEW METHOD: Go back to member selection (Step 2 -> Step 1)
    public function backToMemberSelection()
    {
        $this->modalStep = 1;
        $this->member = null;
        $this->description = '';
        $this->price = '';
    }

    // NEW METHOD: Cancel manual charge modal
    public function cancelManualCharge()
    {
        $this->showManualEntry = false;
        $this->reset([
            'family_search',
            'selected_family_id',
            'selected_member_id',
            'member',
            'selectedMemberForModal',
            'memberRestrictionStatus',
            'memberSpendingLimit',
            'isRestricted',
            'description',
            'price',
            'charges',
            'modalStep'
        ]);
    }

    public function submitCharge()
    {
        if (!$this->member) return;

        // Validate required fields
        $this->validate([
            'description' => 'required|string|max:255',
            'price' => 'required|numeric|min:0.01',
        ]);

        $rule = $this->member->rules()->where('department_id', $this->department->id)->first();

        if ($rule && $rule->is_restricted) {
            session()->flash('error', 'This member is restricted from charging in this department.');
            return;
        }

        if ($rule && $rule->spending_limit !== null && $this->price > $rule->spending_limit) {
            session()->flash('error', 'Amount exceeds spending limit.');
            return;
        }

        // Store temporary charge data for confirmation
        $this->tempChargeData = [
            'charge_datetime' => now(),
            'description' => $this->description,
            'price' => $this->price,
            'member' => $this->member,
            'rule' => $rule
        ];

        // Determine confirmation type based on how charge was initiated
        $this->confirmationType = $this->showManualEntry ? 'manual' : 'rfid';
        
        // Close manual entry modal and show confirmation modal
        $this->showManualEntry = false;
        $this->showConfirmationModal = true;
        $this->confirmationRfidCode = '';
        $this->confirmationError = '';
    }

    public function confirmRfidCharge()
    {
        if (empty($this->confirmationRfidCode)) {
            $this->confirmationError = 'Please scan your RFID to confirm the charge.';
            return;
        }

        if ($this->confirmationRfidCode !== $this->originalRfidCode) {
            $this->confirmationError = 'RFID does not match. Please scan the same RFID card that was used initially.';
            $this->confirmationRfidCode = '';
            return;
        }

        $this->processConfirmedCharge();
    }

    // UPDATED METHOD: Don't reset after manual charge
    public function confirmManualCharge()
    {
        $this->processConfirmedCharge();
    }

    // UPDATED METHOD: Handle different flows for RFID vs Manual
    private function processConfirmedCharge()
    {
        $charge = Charge::create([
            'charge_datetime' => $this->tempChargeData['charge_datetime'],
            'description' => $this->tempChargeData['description'],
            'price' => $this->tempChargeData['price'],
            'user_id' => Auth::id(),
            'family_id' => $this->tempChargeData['member']->family_id,
            'family_member_id' => $this->tempChargeData['member']->id,
            'department_id' => $this->department->id
        ]);
        
        $this->logCreation($charge); 

        if ($this->tempChargeData['rule'] && $this->tempChargeData['rule']->spending_limit !== null) {
            $this->tempChargeData['rule']->spending_limit -= $this->tempChargeData['price'];
            $this->tempChargeData['rule']->save();
        }

        $head = $this->tempChargeData['member']->family->members()->where('role', 'head')->first();
        if ($head && $head->email) {
            Mail::to($head->email)->queue(new ChargeNotification($charge));
        }

        $this->showConfirmationModal = false;
        
        // For manual charges, show step 3 with recent charges
        if ($this->confirmationType === 'manual') {
            $this->modalStep = 3;
            $this->showManualEntry = true;
            $this->loadCharges();
            
            // Clear form fields for next charge
            $this->description = '';
            $this->price = '';
            
            session()->flash('success', 'Charge recorded successfully.');
        } else {
            // For RFID charges, reset everything
            session()->flash('success', 'Charge recorded successfully.');
            $this->resetAfterCharge();
        }
    }

    public function retryRfidScan()
    {
        $this->showConfirmationModal = false;
        $this->tempChargeData = [];
        $this->confirmationRfidCode = '';
        $this->confirmationError = '';
        $this->originalRfidCode = '';
        
        $this->reset([
            'rfid_code',
            'family_search',
            'selected_family_id',
            'selected_member_id',
            'member',
            'selectedMemberForModal',
            'memberRestrictionStatus',
            'memberSpendingLimit',
            'isRestricted',
            'description',
            'price',
            'charges',
            'rfidNotFound',
            'modalStep'
        ]);
        $this->showRfidModal = true;
        $this->showManualEntry = false;
    }

    public function cancelConfirmation()
    {
        $this->showConfirmationModal = false;
        $this->tempChargeData = [];
        $this->confirmationRfidCode = '';
        $this->confirmationError = '';
    }

    private function resetAfterCharge()
    {
        $this->reset([
            'description', 
            'price', 
            'tempChargeData', 
            'confirmationRfidCode', 
            'confirmationError',
            'rfid_code',
            'family_search',
            'selected_family_id',
            'selected_member_id',
            'member',
            'selectedMemberForModal',
            'memberRestrictionStatus',
            'memberSpendingLimit',
            'isRestricted',
            'charges',
            'rfidNotFound',
            'originalRfidCode',
            'modalStep'
        ]);
        $this->showRfidModal = false;
        $this->showManualEntry = false;
    }

    public function loadCharges()
    {
        if ($this->member) {
            $this->charges = Charge::where('family_id', $this->member->family_id)
                ->where('department_id', $this->department->id)
                ->orderBy('charge_datetime', 'desc')
                ->take(10)
                ->get();
        } else {
            $this->charges = [];
        }
    }

    public function getFilteredFamiliesProperty()
    {
        if (empty($this->family_search)) {
            return collect();
        }

        return Family::where('family_name', 'like', '%' . $this->family_search . '%')
            ->limit(10)
            ->get();
    }

    public function getFamilyMembersProperty()
    {
        return $this->selected_family_id
            ? FamilyMember::where('family_id', $this->selected_family_id)->get()
            : collect();
    }

    public function render()
    {
        return view('livewire.frontdesk.universal-dashboard', [
            'filteredFamilies' => $this->filteredFamilies,
        'familyMembers' => $this->familyMembers,
        'chartMonthlyTransactions' => $this->chartMonthlyTransactions,
        'chartDailyAmount' => $this->chartDailyAmount,
        'chartMonthlyTotal' => $this->chartMonthlyTotal,
        'chartTopFamilies' => $this->chartTopFamilies,
        ])->layout('layouts.app');
    }
}