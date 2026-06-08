<?php

namespace App\Http\Controllers;


use App\Models\Customer;
use Illuminate\Http\Request;
use App\Models\FollowUp;
use App\Models\Lead;

class FollowUpController extends Controller
{
    /**
     * ================================
     * SHOW FOLLOW-UPS
     * ================================
     */

public function index(Request $request)
{
    $search = $request->search;

    $followUps = FollowUp::with('lead')
        ->when($search, function ($q) use ($search) {
            $q->whereHas('lead', function ($q2) use ($search) {
                $q2->where('name', 'like', "%{$search}%");
            })
            ->orWhere('note', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(3);

    // $leads = Lead::whereIn('status', ['new', 'assigned', 'pending'])->get();
    $leads = Lead::all();

    return view('followups.index', compact('followUps', 'leads'));
}
    /**
     * ================================
     * STORE FOLLOW-UP
     * ================================
     */
 public function store(Request $request)
{
    $request->validate([
        'lead_id' => 'required|exists:leads,id',
        'note' => 'nullable|string',
        'follow_up_date' => 'nullable|date',
        'status' => 'required'
    ]);

    $lead = Lead::findOrFail($request->lead_id);

    if ($lead->status === 'contacted') {
        return response()->json([
            'success' => false,
            'message' => 'Contacted leads ma follow-up create nathi kari sakta.'
        ], 422);
    }

    FollowUp::create([
        'lead_id' => $request->lead_id,
        'user_id' => auth()->id(),
        'note' => $request->note,
        'followup_date' => $request->follow_up_date,
        'status' => $request->status,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Follow-up Created Successfully'
    ]);
}

    /**
     * ================================
     * UPDATE FOLLOW-UP
     * ================================
     */
public function update(Request $request, $id)
{
    $request->validate([
        'lead_id' => 'required|exists:leads,id',
        'note' => 'nullable|string',
        'follow_up_date' => 'nullable|date',
        'status' => 'required'
    ]);

    $followUp = FollowUp::findOrFail($id);
    $oldStatus = $followUp->status;

    $followUp->update([
        'lead_id' => $request->lead_id,
        'note' => $request->note,
        'followup_date' => $request->follow_up_date,
        'status' => $request->status,
    ]);

   
  if ($request->status === 'customer' && $oldStatus !== 'customer') {

        $lead = $followUp->lead;

        Customer::firstOrCreate(
            ['lead_id' => $lead->id],
            [
                'name' => $lead->name,
                'email' => $lead->email,
                'phone' => $lead->phone,
            ]
        );

        $lead->update([
            'status' => 'customer'
        ]);
    }

    return redirect()
        ->route('followups.index')
        ->with('success', 'Follow-up Updated Successfully');
}
    /**
     * ================================
     * DELETE FOLLOW-UP
     * ================================
     */
    public function destroy($id)
    {
        $followUp = FollowUp::findOrFail($id);
        $followUp->delete();
        return redirect()
            ->route('followups.index')
            ->with(
                'success',
                'Follow-up Deleted Successfully'
            );
    }

public function markContact($id)
{
    $followUp = FollowUp::findOrFail($id);

    $lead = $followUp->lead;

    $lead->update([
        'status' => 'contacted'
    ]);

    // dd($request->status);

    $followUp->update([
        'status' => 'contacted'
    ]);
    return back()->with('success', 'Contact completed successfully');
}

public function updateStatus(Request $request, $id)
{
    $lead = Lead::findOrFail($id);

    $lead->status = $request->status;
    $lead->save();

    if ($request->status == 'pending') {

        FollowUp::create([
            'lead_id' => $lead->id,
            'user_id' => auth()->id(),
            'note' => 'Status changed to Pending',
            'follow_up_date' => now()->addDay(),
        ]);
    }

    return back()->with('success', 'Status updated successfully');
}

}