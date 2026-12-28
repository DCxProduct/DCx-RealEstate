<?php

namespace App\Http\Controllers;

use App\Models\Province;
use App\Models\ValuationRecord;
use App\Services\RentalAreaLookup;
use App\Services\ValuationData;
use App\Services\ValuationWorkflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserValuationController extends Controller
{
    public function __construct(private ValuationData $data, private ValuationWorkflow $workflow) {}

    private function owned()
    {
        return ValuationRecord::where('data->_submission->type', 'user')
            ->where('data->_submission->user_id', auth('web')->id());
    }

    public function index(Request $request)
    {
        $input = $request->validate(['q'=>'nullable|string|max:150']);
        $query = $this->owned();
        if (!empty($input['q'])) {
            $pattern = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], mb_strtolower($input['q'])).'%';
            $query->where(fn($q) => $q->whereRaw("LOWER(COALESCE(data->>'case_number', '')) LIKE ? ESCAPE '!'", [$pattern])
                ->orWhereRaw("LOWER(COALESCE(data->>'address', '')) LIKE ? ESCAPE '!'", [$pattern]));
        }
        return view('user.valuations.index', ['items'=>$query->latest('id')->paginate(20)->withQueryString()]);
    }

    public function create() { return $this->form(); }

    public function edit(int $id) { return $this->form($this->owned()->findOrFail($id)); }

    private function form(?ValuationRecord $item = null)
    {
        $selection = $item?->data['_submission']['location'] ?? [];
        $districts = DB::table('districts')->where('province_code', old('province',$selection['province'] ?? ''))->get();
        $communes = DB::table('communes')->where('district_code', old('district',$selection['district'] ?? ''))->get();
        $villages = DB::table('villages')->where('commune_code', old('commune',$selection['commune'] ?? ''))->get();
        $types = ValuationRecord::whereNotNull('published_data')->selectRaw("DISTINCT published_data->>'property_type' AS name")->orderBy('name')->pluck('name');
        return view('user.valuations.form', compact('item','selection','districts','communes','villages','types')+['provinces'=>Province::orderBy('name_en')->get()]);
    }

    private function payload(Request $request): array
    {
        $selection = $request->validate([
            'province'=>'required|string|max:32','district'=>'required|string|max:32',
            'commune'=>'required|string|max:32','village'=>'nullable|string|max:32','address'=>'required|string|max:4000',
        ]);
        unset($selection['address']);
        app(RentalAreaLookup::class)->locate($selection);
        $payload = $this->data->record(array_merge($request->all(), ['source'=>'User submission']));
        $payload['_submission'] = ['type'=>'user', 'user_id'=>(int)auth('web')->id(), 'location'=>$selection];
        return $payload;
    }

    public function store(Request $request)
    {
        $payload = $this->payload($request);
        DB::transaction(function () use ($payload) {
            $item = ValuationRecord::create(['data'=>$payload,'fingerprint'=>$this->data->fingerprint($payload),'status'=>'pending_review']);
            $this->data->event('records',$item->id,'created',null,[
                'actor_type'=>'user','user_id'=>(int)auth('web')->id(),'status'=>'pending_review','version'=>$item->version ?? 1,'data'=>$payload,
            ]);
        });
        return redirect()->route('user.valuations.index')->with('success',__('user_valuation.submitted'));
    }

    public function update(Request $request, int $id)
    {
        $item = $this->owned()->findOrFail($id);
        $version = $request->validate(['version'=>'required|integer|min:1'])['version'];
        $payload = $this->payload($request);
        DB::transaction(function () use ($item,$version,$payload) {
            $context = ['actor_type'=>'user','user_id'=>(int)auth('web')->id()];
            $updated = $this->workflow->act('records',$item->id,$version,'update',null,$payload,actorContext:$context);
            $this->workflow->act('records',$item->id,$updated->version,'submit',null,actorContext:$context);
        });
        return redirect()->route('user.valuations.index')->with('success',__('user_valuation.submitted'));
    }
}
