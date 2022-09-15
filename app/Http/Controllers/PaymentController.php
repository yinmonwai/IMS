<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ApplicationHead;
use App\Models\MachineType;
use App\Models\Payment;
use Illuminate\Support\Facades\Session;

class PaymentController extends Controller
{
    public function getKeyGenerate(Request $request)
    {
        $hash_value=$this->generate_hash_value($request);
        return response()->json([
            'hash_value' => $hash_value,
            'message' => 'Successfully generated.',
        ]);
    }
    public function apiFormShow (Request $request){
        // $value = $request->amount;
        // $total = 1000000000000;
        // $format_amount = substr(($value * 100) + $total, 1);
        
        $hash_value=$this->generate_hash_value($request);
        $merchantID=$request->merchantID;
        $invoiceNo=$request->invoiceNo;
        $productDesc=$request->productDesc;
        $amount=$request->amount;
        $currencyCode=$request->currencyCode;
        
        $payment = new Payment();
        $payment->application_head_id = session('applicationHeadId');
        $payment->invoiceNo = $invoiceNo;
        $payment->save();
        
        return view('payment/apiFormShow',compact('merchantID','invoiceNo','hash_value','productDesc','amount','currencyCode'));
    }
    public function imsPaymentRequest(Request $request){
        MachineType::create([
            'name' => $request,
        ]); 
    }
    public function imsPaymentResponse(Request $request){
        // dd($request->merchantID);
        
        $payment = Payment::where('invoiceNo', $request->invoiceNo);
        
        if($request->status == 'AP'){
            // dd($payment->get());
            // $res = $payment->first();
            // dd($res->id);
            $application_head = ApplicationHead::find($payment->first()->application_head_id);
            $application_head->update([
                'status_id' => 1
            ]);
            
            
            $payment->update([
                'merchantID' => $request->merchantID,
                'respCode' => $request->respCode,
                'pan' => $request->pan,
                'amount' => $request->amount,
                'tranRef' => $request->tranRef,
                'approvalCode' => $request->approvalCode,
                'dateTime' => $request->dateTime,
                'status' => $request->status,
                'failReason' => $request->failReason,
                'userDefined1' => $request->userDefined1,
                'userDefined2' => $request->userDefined2,
                'userDefined3' => $request->userDefined3,
                'categoryCode' => $request->categoryCode,
                'hashValue' => $request->hashValue,
            ]);
            return redirect()->route('home')->with('applied_success', 'Successfully applied');
        }else{
            $application_head = ApplicationHead::find($payment->first()->application_head_id);
            $application_head->update([
                'status_id' => 12
            ]);

            $payment->update([
                'merchantID' => $request->merchantID,
                'respCode' => $request->respCode,
                'pan' => $request->pan,
                'amount' => $request->amount,
                'tranRef' => $request->tranRef,
                'approvalCode' => $request->approvalCode,
                'dateTime' => $request->dateTime,
                'status' => $request->status,
                'failReason' => $request->failReason,
                'userDefined1' => $request->userDefined1,
                'userDefined2' => $request->userDefined2,
                'userDefined3' => $request->userDefined3,
                'categoryCode' => $request->categoryCode,
                'hashValue' => $request->hashValue,
            ]);

            return redirect()->route('applyForms')->with('payment_fail', 'Payment unsuccessful! Please check your card and refill the form.');
        }
    }
    function generate_hash_value($request)
    {  
        $input_fields_array = $request->except('_token');  
        $signature_string = $this->create_signature_string($input_fields_array);
        $secret_key='EKB1C6TH8QM6ZSWZ45YZRP5IH21NHCCI';
        
        $hash_value = hash_hmac('sha1', $signature_string, $secret_key, false);
        $hash_value = strtoupper($hash_value);
        
        return $hash_value;
    }
    function create_signature_string($input_fields_array)
    {
        sort($input_fields_array, SORT_STRING);
        
        $signature_string = "";
        foreach($input_fields_array as $value)
        {
            if ($value != "")
            {
                $signature_string .= $value;    
            }
        }
    
        return $signature_string;
    }
}
