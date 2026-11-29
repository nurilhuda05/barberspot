<?php

namespace App\Http\Controllers;

use App\Models\Barbershop;
use App\Models\District;
use App\Models\Facility;
use Illuminate\Http\Request;

class BarbershopCatalogController extends Controller
{
    public function index(Request $request)
    {
        $districts = District::orderBy('name')->get();
        $facilities = Facility::orderBy('name')->get();

        $barbershops = Barbershop::query()
            ->where('verification_status', 'verified')
            ->with(['district', 'facilities', 'photos'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('district_id'), function ($query) use ($request) {
                $query->where('district_id', $request->integer('district_id'));
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $category = $request->string('category')->toString();
                if (in_array($category, ['man', 'women'], true)) {
                    $query->whereIn('category', [$category, 'man and women']);
                } else {
                    $query->where('category', $category);
                }
            })
            ->when($request->filled('facility_id'), function ($query) use ($request) {
                $query->whereHas('facilities', function ($subQuery) use ($request) {
                    $subQuery->where('facilities.id', $request->integer('facility_id'));
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('barbershops.index', [
            'barbershops' => $barbershops,
            'districts' => $districts,
            'facilities' => $facilities,
        ]);
    }

    public function show(Request $request, Barbershop $barbershop)
    {
        abort_unless($barbershop->verification_status === 'verified', 404);

        $barbershop->load([
            'district',
            'owner',
            'facilities',
            'services',
            'operatingHours',
            'photos',
            'reviews' => function ($query) {
                $query->with('user')->latest();
            },
        ]);

        $isFavorited = false;
        if ($request->user()) {
            $isFavorited = $barbershop->favorites()
                ->where('user_id', $request->user()->id)
                ->exists();
        }

        return view('barbershops.show', [
            'barbershop' => $barbershop,
            'isFavorited' => $isFavorited,
        ]);
    }
}
