<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\WorkOrdersExport;
use App\Imports\WorkOrdersImport;
use App\Exports\BrandsExport;
use App\Imports\BrandsImport;
use App\Exports\PlantsExport;
use App\Imports\PlantsImport;
use App\Exports\QcParametersExport;
use App\Imports\QcParametersImport;

class BulkDataController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Bulk/Index');
    }

    public function template($type)
    {
        $headers = [];
        $filename = 'template_' . $type . '.csv';
        $exportPath = public_path('exports');

        if (!file_exists($exportPath)) {
            mkdir($exportPath, 0755, true);
        }

        switch ($type) {
            case 'work-orders':
                $headers = ['WO Number', 'PO Number', 'Invoice Number', 'Customer Name', 'Brand', 'Plant', 'Category', 'Quantity', 'Unit', 'Status', 'Remarks', 'Order Date'];
                break;
            case 'brands':
                $headers = ['Name', 'Code', 'Industry', 'Feature', 'Active'];
                break;
            case 'plants':
                $headers = ['Name', 'Code', 'Location', 'Active'];
                break;
            case 'parameters':
                $headers = ['Category Name', 'Parameter Name', 'Code', 'Type', 'Unit', 'Min Value', 'Max Value', 'Options (Comma Separated)', 'Mandatory', 'Active'];
                break;
            default:
                abort(404);
        }

        $filePath = $exportPath . '/' . $filename;
        $file = fopen($filePath, 'w');
        
        // Add BOM for Excel compatibility
        fputs($file, "\xEF\xBB\xBF");
        fputcsv($file, $headers);
        fclose($file);

        return response()->download($filePath, $filename);
    }
    
    public function export($type)
    {
        // Clear buffer
        if (ob_get_level()) ob_end_clean();

        $filename = '';
        $export = null;

        switch ($type) {
            case 'work-orders':
                $export = new WorkOrdersExport;
                $filename = 'work-orders-' . date('Y-m-d') . '.csv';
                break;
            case 'brands':
                $export = new BrandsExport;
                $filename = 'brands-' . date('Y-m-d') . '.csv';
                break;
            case 'plants':
                $export = new PlantsExport;
                $filename = 'plants-' . date('Y-m-d') . '.csv';
                break;
            case 'parameters':
                $export = new QcParametersExport;
                $filename = 'qc-parameters-' . date('Y-m-d') . '.csv';
                break;
            default:
                abort(404);
        }

        $csvData = Excel::raw($export, \Maatwebsite\Excel\Excel::CSV);

        return response($csvData)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
            'type' => 'required|string'
        ]);

        $file = $request->file('file');
        $type = $request->input('type');

        try {
            switch ($type) {
                case 'work-orders':
                    Excel::import(new WorkOrdersImport, $file);
                    break;
                case 'brands':
                    Excel::import(new BrandsImport, $file);
                    break;
                case 'plants':
                    Excel::import(new PlantsImport, $file);
                    break;
                case 'parameters':
                    Excel::import(new QcParametersImport, $file);
                    break;
                default:
                    abort(404);
            }
            
            return redirect()->back()->with('success', 'Data imported successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['file' => 'Import failed: ' . $e->getMessage()]);
        }
    }
}
