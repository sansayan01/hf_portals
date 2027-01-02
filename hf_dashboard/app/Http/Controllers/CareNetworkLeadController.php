<?php

namespace App\Http\Controllers;

use App\Models\CareNetworkLead;
use App\Models\CareNetworkUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Admin inbox for "Become a Care Partner" requests submitted from hforg.in.
 */
class CareNetworkLeadController extends Controller
{
    private function authorizeManage()
    {
        if (!auth()->user() || !auth()->user()->hasPermission('care_network.manage')) {
            abort(403, 'You do not have permission to manage the Care Network.');
        }
    }

    public function index(Request $request)
    {
        $this->authorizeManage();

        $query = CareNetworkLead::query();
        if ($request->filled('status') && array_key_exists($request->input('status'), CareNetworkLead::STATUS_LABELS)) {
            $query->where('status', $request->input('status'));
        }
        if ($search = trim((string) $request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('hospital_name', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('district', 'like', "%{$search}%");
            });
        }

        $leads = $query->orderByRaw("FIELD(status, 'new', 'contacted', 'converted', 'rejected')")
            ->orderByDesc('created_at')->paginate(20)->withQueryString();

        $stats = [
            'new' => CareNetworkLead::where('status', 'new')->count(),
            'contacted' => CareNetworkLead::where('status', 'contacted')->count(),
            'converted' => CareNetworkLead::where('status', 'converted')->count(),
            'total' => CareNetworkLead::count(),
        ];

        return view('care_network.leads', compact('leads', 'stats'));
    }

    public function status(Request $request, CareNetworkLead $lead)
    {
        $this->authorizeManage();
        $status = $request->input('status');
        if (!array_key_exists($status, CareNetworkLead::STATUS_LABELS)) {
            return back()->with('error', 'Invalid lead status.');
        }
        $lead->update(['status' => $status]);
        return back()->with('success', 'Lead marked as ' . strtolower(CareNetworkLead::STATUS_LABELS[$status]) . '.');
    }

    /**
     * One-click empanelment: turn a lead into an editable Care Network unit.
     * Redirects to the edit form so staff can add photo, benefits & featured.
     */
    public function convert(CareNetworkLead $lead)
    {
        $this->authorizeManage();

        if ($lead->converted_unit_id) {
            return redirect()->route('care-network.edit', $lead->converted_unit_id);
        }

        $unit = CareNetworkUnit::create([
            'name' => $lead->hospital_name,
            'type' => $lead->type,
            'district' => $lead->district,
            'area' => $lead->area,
            'phone' => $lead->phone,
            'show_phone' => true,
            'description' => $lead->message,
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => 0,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        $lead->update(['status' => 'converted', 'converted_unit_id' => $unit->id]);
        Cache::forget('care_network_public_v1');

        return redirect()->route('care-network.edit', $unit)
            ->with('success', '"' . $unit->name . '" empanelled! Add a photo, benefit line and tick Featured to show on the homepage.');
    }

    public function destroy(CareNetworkLead $lead)
    {
        $this->authorizeManage();
        $lead->delete();
        return back()->with('success', 'Lead removed.');
    }
}
