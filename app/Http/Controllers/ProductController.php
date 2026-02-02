<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
	private string $file = 'product.json';
	
    public function index(){
		
        return view('home');
    }
	
	private function readJson()
    {
        if (!Storage::exists($this->file)) {
            Storage::put($this->file, "[]");
        }
        return json_decode(Storage::get($this->file), true);
    }
	
    public function productloaddt(Request $request)
    {
        $data = $this->readJson();

        if ($request->order) {
            $col = $request->order[0]['column'];
            $dir = $request->order[0]['dir'];

            $columns = ["product_name", "quantity", "price", "datetime"];

            usort($data, function ($a, $b) use ($columns, $col, $dir) {
                if ($dir === "asc") {
                    return strcmp($a[$columns[$col]], $b[$columns[$col]]);
                } else {
                    return strcmp($b[$columns[$col]], $a[$columns[$col]]);
                }
            });
        }

        $total = count($data);
		
        $start = $request->start;
        $length = $request->length;

        $model = array_slice($data, $start, $length);

        foreach ($model as &$mrow) {
            $mrow['total_value'] = $mrow['quantity'] * $mrow['price'];
        }

		$data['draw'] = intval($request->draw);
		$data['recordsTotal'] = $total;
		$data['recordsFiltered'] = $total;
		$data['data'] = $model;

		return response()->json($data);
    }
	
	public function productform(Request $request){
		$dataid = $request->dataid;
		$dataaction = $request->dataaction;
		
		return view('productform', [
			'dataid'=>$dataid,
			'dataaction'=>$dataaction
		]);
    }
	
	public function productsave(Request $request){
		$dataid = $request->dataid;
		$dataaction = $request->dataaction;
		
		$request->validate([
            'product_name' => 'required',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0'
        ]);
		
		$payload = $this->readJson();
		if($dataaction == 'Add'){
			$payload[] = [
				"id" => uniqid(),
				"product_name" => $request->product_name,
				"quantity" => intval($request->quantity),
				"price" => floatval($request->price),
				"datetime" => date('Y-m-d H:i:s'),
			];
			
		}else{
			foreach ($payload as &$row) {
				if ($row['id'] === $dataid) {
					$row['product_name'] = $request->product_name;
					$row['quantity'] = intval($request->quantity);
					$row['price'] = floatval($request->price);
				}
			}
		}
		
		Storage::put($this->file, json_encode($payload, JSON_PRETTY_PRINT));
		
		$data['code'] = 200;
		$data['status'] = 'success';
		$data['message'] = 'Data saved successfully';
		
		return response()->json($data);
    }

}
