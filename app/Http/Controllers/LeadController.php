<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\FollowUp;
use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\User;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        if (auth()->user()->name == 'admin' || auth()->user()->name == 'manager') {
            $leads = Lead::query();
        } else {
            $leads = Lead::where('assigned_to', auth()->id());
        }

        $leads = $leads->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('status', 'LIKE', "%{$search}%");
            });
        })
        ->latest()
        ->paginate(3);

        $users = User::where('role', 'executive')->get();

        return view('leads.index', compact('leads', 'users'));
    }

 public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'nullable|email',
        'phone' => 'nullable',
        'status' => 'required',
        'assigned_to' => 'nullable|exists:users,id',
    ]);

    Lead::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
    'status' => 'pending',

        // ✅ if admin assigns → use it
        // otherwise auto assign to creator
        'assigned_to' => $request->assigned_to ?? auth()->id(),
    ]);

    return redirect()->route('leads.index')
        ->with('success', 'Lead Created Successfully');
}

public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required'
    ]);

    $lead = Lead::where('assigned_to', auth()->id())
                ->findOrFail($id);

    $oldStatus = strtolower($lead->status);
    $newStatus = strtolower($request->status);

    // Lead Update
    $lead->update([
        'status' => $newStatus,
        'note' => $request->note,
        'followup_date' => $request->followup_date
    ]);

    // ===============================
    // CONTACTED → FOLLOW UP
    // ===============================
    if ($newStatus === 'contacted' && $oldStatus !== 'contacted') {

        FollowUp::create([
            'lead_id' => $lead->id,
            'user_id' => auth()->id(),
            'status' => 'contacted',
            'note' => $request->note,
            'followup_date' => $request->followup_date,
        ]);
    }

    // ===============================
    // PENDING → FOLLOW UP
    // ===============================
    if ($newStatus === 'pending' && $oldStatus !== 'pending') {

        FollowUp::create([
            'lead_id' => $lead->id,
            'user_id' => auth()->id(),
            'status' => 'pending',
            'note' => $request->note,
            'followup_date' => $request->followup_date,
        ]);
    }

    // ===============================
    // CUSTOMER → CUSTOMER TABLE
    // ===============================
    if ($newStatus === 'customer' && $oldStatus !== 'customer') {

        if (!Customer::where('lead_id', $lead->id)->exists()) {

            Customer::create([
                'lead_id' => $lead->id,
                'name' => $lead->name,
                'email' => $lead->email,
                'phone' => $lead->phone,
            ]);
        }
    }

    return response()->json([
        'success' => true,
        'message' => 'Lead Updated Successfully'
    ]);
}
public function myLeads()
{
    $leads = Lead::with(['followUps' => function ($q) {
        $q->latest();
    }])
    ->where('assigned_to', auth()->id())
    ->latest()
    ->paginate(3);

    return view('leads.my-leads', compact('leads'));
}

public function destroy($id)
{
    $lead = Lead::findOrFail($id);

    $user = auth()->user();

    // Admin / Manager can delete anything
    if ($user->name === 'admin' || $user->name === 'manager') {
        $lead->delete();

        return back()->with('success', 'Lead Deleted Successfully');
    }

    // Normal user: only own leads with allowed status
    if (
        $lead->assigned_to == $user->id &&
      in_array($lead->status, ['new', 'contacted', 'pending'])
    ) {
        $lead->delete();

        return back()->with('success', 'Lead Deleted Successfully');
    }

    abort(403, 'You are not allowed to delete this lead');
}

public function getPendingLeadCount()
{
    $user = auth()->user();

    if (!$user) {
        return response()->json(['count' => 0]);
    }

    $count = Lead::where('assigned_to', $user->id)
        ->where('status', 'pending')
        ->count();

    return response()->json([
        'count' => $count
    ]);
}

public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required',
        'email' => 'nullable|email',
        'phone' => 'nullable',
        'status' => 'required',
        'assigned_to' => 'nullable|exists:users,id',
    ]);

    $lead = Lead::findOrFail($id);

    $lead->update([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'status' => $request->status,
        'assigned_to' => $request->assigned_to,
    ]);

    return redirect()->route('leads.index')
        ->with('success', 'Lead Updated Successfully');
}



}