<?php
namespace App\Http\Controllers;
use App\Models\Unit;
use App\Services\UnitService;
use App\Interfaces\UnitRepositoryInterface;
use Illuminate\Http\Request;
class UnitController extends Controller
{
    private $unitRepo;
    private $unitService;
    public function __construct(
        UnitRepositoryInterface $unitRepo,
        UnitService $unitService
    ) {
        $this->unitRepo     = $unitRepo;
        $this->unitService  = $unitService;
    }
    public function index()
    {
        $units = $this->unitService->getUnitList(6);
        return view('unit.index', compact('units'));
    }
    public function create()
    {
        return view('unit.add');
    }
    public function store(Request $request)
    {
        $this->unitService->handleStoreUnit($request->all());
        return redirect()->route('unit.index')->with('success', 'Unit created successfully.');
    }
    public function show($id)
    {
        $unit = $this->unitRepo->findById($id);
        return response()->json(['status' => 200, 'data' => $unit]);
    }
    public function edit($id)
    {
        $unit = $this->unitRepo->findById($id);
        return view('unit.edit', compact('unit'));
    }
    public function update(Request $request, $id)
    {
        $this->unitService->handleUpdateUnit($id, $request->all());
        return redirect()->route('unit.index')->with('success', 'Unit updated successfully.');
    }
    public function destroy($id)
    {
        $this->unitService->deleteUnit($id);
        return redirect()->route('unit.index')->with('success', 'Unit deleted successfully.');
    }
}
