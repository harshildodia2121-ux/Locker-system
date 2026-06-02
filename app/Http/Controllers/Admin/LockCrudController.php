<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\LockRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Symfony\Component\HttpFoundation\Request;
use App\Models\codes;
use App\Models\Lock;
use App\Models\transactions;
use Mail;
use Illuminate\Support\Facades\Validator;
/**
 * Class LockCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class LockCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     * 
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\App\Models\Lock::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/lock');
        CRUD::setEntityNameStrings('lock', 'locks');
        $this->crud->denyAccess('show');

        $this->crud->addButtonFromModelFunction('line', 'open_google', 'openGoogle', 'beginning');
    }

    public function sentemail(request $req)
    {
        $data=['name'=>($req->name??''),'sno'=>($req->serial??''),'pr'=>($req->provider??''),'cd'=>($req->code??''),'status'=>'0'];
        $user['to']= $req->email;

        try {
            $mail = Mail::send('mail', $data, function ($message) use ($user) {
                $message->to($user['to']);
                $message->subject('Customer Lock Details');
            });
            return response()->json(['status' => '100']);
        
        } catch (\Exception $e) {
            return response()->json(['status' => '200']);
        }
    }

    public function sentemails(request $req)
    {   
        $id=$req->id??0;
        if($req->status == 0)
        {
                
        $d1 = transactions::join('locks', 'transactions.lock_id', '=', 'locks.id')
        ->where('locks.id', $id)
        ->orderBy('transactions.id', 'DESC')
        ->limit(1)
        ->select('transactions.id','transactions.name','transactions.email','locks.serialno', 'locks.provider', 'transactions.current_code', 'transactions.allocation_date')
        ->first();
                
            
            $data = [
                'name' => $d1->name ?? '',
                'sno' => $d1->serialno ?? '',
                'pr' => $d1->provider??'',
                'cd'=>$d1->current_code??'',
                'date'=>$d1->allocation_date??'',
                'status'=>'1'
            ];
        
            $user['to']= ($d1->email??'');
            try {
                    $mail = Mail::send('mail', $data, function ($message) use ($user) {
                        $message->to($user['to']);
                        $message->subject('Customer Allocation Details');
                    });
                    return response()->json(['status' => '100']);
                
                } catch (\Exception $e) {
                    return response()->json(['status' => '200']);
                }
        }
       else
       {
                    $result = codes::join('locks', 'locks.id', '=', 'code.lock_id')
                    ->select('locks.serialno', 'locks.provider', 'code.id As codeid','code.lock_id','code.code_value')
                    ->where('code.status','0')  
                    ->where('code.lock_id', $id)
                    ->limit(1)
                    ->first();
                    if($result == null)
                    {
                        return response()->json(['status' => '300']);
                    }
                    else
                    {
                            $code = codes::where("id", $result->codeid)->first();
                            $code->status = "1";
                            if($code->save())
                            {
                                $data=new transactions();
                                $data->name=$req->name??'-';
                                $data->email=$req->email??'-';
                                $data->lock_id=$req->id??'-';
                                $data->current_code=$result->code_value??'';
                                $data->allocation_date=$req->allicationdate??'';
                                $data->expiration_date=$req->expirationdate??'';
                                if($data->save())
                                {
                                    $d1 = transactions::join('locks', 'transactions.lock_id', '=', 'locks.id')
                                    ->where('locks.id', $id)
                                    ->orderBy('transactions.id', 'DESC')
                                    ->limit(1)
                                    ->select('transactions.id','transactions.name','transactions.email','locks.serialno', 'locks.provider', 'transactions.current_code', 'transactions.allocation_date')
                                    ->first();
                                
                            
                                    $data = [
                                        'name' => $d1->name ?? '',
                                        'sno' => $d1->serialno ?? '',
                                        'pr' => $d1->provider??'',
                                        'cd'=>$d1->current_code??'',
                                        'date'=>$d1->allocation_date??'',
                                        'status'=>'1'
                                    ];

                                    $user['to']= ($d1->email??'');
                                    try {
                                            $mail = Mail::send('mail', $data, function ($message) use ($user) {
                                                $message->to($user['to']);
                                                $message->subject('Customer Allocation Details');
                                            });
                                            return response()->json(['status' => '100']);
                                        
                                        } catch (\Exception $e) {
                                            return response()->json(['status' => '200']);
                                        }
                                }
                                else
                                {
                                    return response()->json(['status' => '200']);
                                }

                            }
            }
        }


  
    }


    public function showlockinfo($id)
    {
        $data=\App\Models\Lock::find($id);
        $code = transactions::where('lock_id', $id)
        ->orderBy('id', 'DESC')
        ->limit(3)
        ->pluck('current_code');

        $trans = transactions::where('lock_id', $id)
        ->orderBy('id', 'DESC')
        ->limit(1)
        ->first();

        return view('lock.lock-info',compact("data","code","trans"));
       
      
    }

    public function showlock(request $req)
    {
        $data=transactions::select('lock_id')->where('allocation_date', '<=', $req->end)
            ->where('expiration_date', '>=', $req->start)
            ->get();    
        $lock=Lock::whereNotIn('id',$data)->get();
        return response()->json($lock);
    }
    public function savetransaction(request $req)
    {
       

        $result = codes::join('locks', 'locks.id', '=', 'code.lock_id')
        ->select('locks.serialno', 'locks.provider', 'code.id As codeid','code.lock_id','code.code_value')
        ->where('code.status','0')  
        ->where('code.lock_id', $req->lock)
        ->limit(1)
        ->first();

        if($result == null)
        {
            return response()->json(['status' => '300']);
        }
        else
        {
            $code = codes::where("id", $result->codeid)->first();
            $code->status = "1";
            if($code->save())
            {
                $data=new transactions();
                $data->name=$req->name??'-';
                $data->email=$req->email??'-';
                $data->lock_id=$req->lock??'-';
                $data->current_code=$result->code_value??'';
                $data->allocation_date=$req->allocationDate;
                $data->expiration_date=$req->expirationDate;
                if($data->save())
                {
                    return response()->json(['status' => '100']);
                }
                else
                {
                    return response()->json(['status' => '200']);
                }
    
            }
        }

      
    
    }

    public function lockfetch(request $req)
    {
        $result = codes::join('locks', 'locks.id', '=', 'code.lock_id')
        ->select('locks.serialno', 'locks.provider', 'code.lock_id','code.code_value')
        ->where('code.status','0')   
        ->where('code.lock_id', $req->lockid)
        ->limit(1)
        ->get();

        return response()->json($result);
    }




    public function csvupload(request $req)
    {
         $rules = array(
            'file' => 'required|mimes:csv,txt',
        );    
      
        $validator = Validator::make( $req->all(), $rules );



        if ($validator->fails()) {
            return response()->json([
                        'error' => $validator->errors()->all()
                    ]);
        }


        $file = $req->file('file');

        if ($file->isValid()) {

            $filePath = $file->getPathname();
            $csvData = array_map('str_getcsv', file($filePath));
            if($csvData !=null)
            {
                $codecheck=codes::where("lock_id",$req->lock_id)->get();
                if ($codecheck->count() > 0) {
                    if($csvData[0][5] == "current_code")
                    {
                        $deletecode=codes::where('lock_id', $req->lock_id)->delete();
                        if($deletecode)
                        { 
                            foreach($csvData as $data)
                            {
                                $prints[]= array_slice($data, 6);
                            }
                         
                                $modifiedArray = array_map(function($value) {
                                    return str_replace("'", "", $value);
                                }, $prints);
                                
                                $codesData = $modifiedArray[0];
                                $codeValues = $modifiedArray[1];
                                $codesData = array_values($codesData);


                                foreach ($codesData as $key => $print) {
                                    if ($print !== null && is_numeric($print)) {
                                        $code = new codes();
                                        $code->lock_id = $req->lock_id;
                                        $code->code = $print;
                                        $code->code_value = $codeValues[$key];
                                        $code->save();
                                    }
                                }
                                    unset($modifiedArray);
                                    

                                    return response()->json(['status' => '100']);
                                }
                            }
                            else
                            {
                                return response()->json(['status' => '200']);
                            }
                    }
                    else
                    {
                       
                        if($csvData[0][5] == "current_code")
                        {
                            foreach($csvData as $data)
                            {
                                $prints[]= array_slice($data, 6);
                            }
                         
                                $modifiedArray = array_map(function($value) {
                                    return str_replace("'", "", $value);
                                }, $prints);
                                
                                $codesData = $modifiedArray[0];
                                $codeValues = $modifiedArray[1];
                                $codesData = array_values($codesData);


                                foreach ($codesData as $key => $print) {
                                    if ($print !== null && is_numeric($print)) {
                                        $code = new codes();
                                        $code->lock_id = $req->lock_id;
                                        $code->code = $print;
                                        $code->code_value = $codeValues[$key];
                                        $code->save();
                                    }
                                }
                                unset($modifiedArray);
                            return response()->json(['status' => '100']);
                        }
                        else
                        {
                            return response()->json(['status' => '200']);
                        }
                    }
            }
            else
            {
                return response()->json(['status' => '300']);
            }
         }
    }

 

    /**
     * Define what happens when the List operation is loaded.
     * 
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        CRUD::addColumn(['name' => 'serialno', 'type' => 'text','label'=>'Serial No']); 
        CRUD::addColumn(['name' => 'mastercode', 'type' => 'text','label'=>'Master Code']); 
        CRUD::addColumn(['name' => 'initialcode', 'type' => 'text','label'=>'Initial Code']); 
        CRUD::addColumn(['name' => 'provider', 'type' => 'text','label'=>'Provider']); 
        CRUD::addColumn(['name' => 'location', 'type' => 'text','label'=>'Location']);
        CRUD::addColumn(['name' => 'notes', 'type' => 'text','label'=>'Notes']);
       
        
        

        /**
         * Columns can be defined using the fluent syntax or array syntax:
         * - CRUD::column('price')->type('number');
         * - CRUD::addColumn(['name' => 'price', 'type' => 'number']); 
         */
    }

    /**
     * Define what happens when the Create operation is loaded.
     * 
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        CRUD::setValidation(LockRequest::class);

        CRUD::addField(['name' => 'serialno', 'type' => 'number','label'=>'Serial No',
        'wrapper'   => [ 
            'class'      => 'col-12'
         ]]);
        CRUD::addField(['name' => 'mastercode', 'type' => 'number','label'=>'Master Code',
        'wrapper'   => [ 
            'class'      => 'col-12'
         ]]);
        CRUD::addField(['name' => 'initialcode', 'type' => 'number','label'=>'Initial Code',
        'wrapper'   => [ 
            'class'      => 'col-12'
         ]]);
        CRUD::addField(['name' => 'provider', 'type' => 'text','label'=>'Provider',
        'wrapper'   => [ 
            'class'      => 'col-12',
          
         ]]);
        CRUD::addField(['name' => 'location', 'type' => 'text','label'=>'Location',
        'wrapper'   => [ 
            'class'      => 'col-12'
         ]]);
        CRUD::addField(['name' => 'notes', 'type' => 'text','label'=>'Notes',
        'wrapper'   => [ 
            'class'      => 'col-12'
         ]]);
        

        /**
         * Fields can be defined using the fluent syntax or array syntax:
         * - CRUD::field('price')->type('number');
         * - CRUD::addField(['name' => 'price', 'type' => 'number'])); 
         */
    }

    /**
     * Define what happens when the Update operation is loaded.
     * 
     * @see https://backpackforlaravel.com/docs/crud-operation-update
     * @return void
     */
    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }

  

}
