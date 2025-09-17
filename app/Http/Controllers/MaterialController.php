<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materials;
use App\Models\WithdrawnMaterials;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class MaterialController extends Controller
{
    public function addStock(Request $request)
    {
        $material = Materials::find($request->id);
        if ($material) {
            $material->material_stocks += $request->quantity;
            $material->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }

    public function deductStock(Request $request)
    {
        $material = Materials::find($request->id);
        if ($material) {
            $material->material_stocks -= $request->quantity;
            $material->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'material_name' => [
                'required',
                Rule::unique('materials', 'material_name')->ignore($id),
            ],
            'material_stocks' => 'required|numeric',
            'material_unit' => 'required|string',
        ]);

        $material = Materials::find($id);
        if ($material) {
            $material->material_name = $request->material_name;
            $material->material_stocks = $request->material_stocks;
            $material->material_unit = $request->material_unit;
            $material->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }

    public function create(Request $request)
    {
        $request->validate([
            'material_name' => 'required|unique:materials,material_name',
            'material_stocks' => 'required|numeric',
            'material_unit' => 'required|string',
        ]);

        $material = new Materials();
        $material->material_name = $request->material_name;
        $material->material_stocks = $request->material_stocks;
        $material->material_unit = $request->material_unit;
        $material->save();

        return response()->json(['success' => true]);
    }

    public function withdrawnMaterials(Request $request)
    {
        WithdrawnMaterials::create([
            'pra_id' => $request['pra_id'],
            'material_id' => $request['id'],
            'material_deducted_stocks' => $request['quantity'],
            'material_deducted_unit' => $request['unit'],
        ]);
        
        $material = Materials::find($request->id);
        if ($material) {
            $material->material_stocks -= $request->quantity;
            $material->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }    
}
