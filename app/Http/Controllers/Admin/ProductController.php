<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;


class ProductController extends Controller
{
    public $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if ($this->request->ajax() && $this->request->input('ajaxData') == 1) {
            $data = Product::with(['getCategory'])->where('status', '!=', 3);
            //     ->orderBy('products.title', 'asc');
            // dd($data->get()->toArray());

            $order = $this->request->input('order');

            if (is_null($order)) {
                $data->orderByRaw('id desc');
            }
            return DataTables::of($data)
                /*:- add new column -:*/
                ->addColumn('action', function ($data) {
                    $action_buttion = '<div  class="text-nowrap btn-action text-center"><a data-toggle="tooltip" data-placement="top"  data-original-title="Edit"
                             href="' . route('admin.product.edit', encodeC($data->id)) . '" class="btn btn-xs btn-default"><i class="fa fa-edit "></i></a> '
                        . ' <a data-toggle="tooltip" data-placement="top"
                            title="Delete" data-href="' . route('admin.product.destroy', encodeC($data->id)) . '" class="btn btn-xs btn-default" href="javascript:;" onclick="destroyCategory(this)" ><i class="fa fa-trash "></i></a></div>';

                    return $action_buttion;
                })

                ->editColumn('short_description', function ($data) {
                    return $data->description ?  Str::limit($data->description, 50, '...') : '';
                })

                /*:- edit column -:*/
                ->editColumn('status', function ($data) {
                    $status = ($data->status == '1') ? 'Active' : 'Inactive';
                    $status_color = ($data->status == '1') ? 'text-center text-success' : 'text-center text-danger';

                    return  ' <p class="' . $status_color . '">' . $status . '</p>';
                })
                ->rawColumns(['action', 'status', 'short_description'])

                /*:- add new html column -:*/
                ->filterColumn('status', function ($query, $keyword) {
                    $query->whereRaw("if(status = '1' , 'Active' , IF(status = '2', 'Inactive', null) ) like ?", ["%$keyword%"]);
                })

                ->addIndexColumn()
                ->make(true);
        }

        return view('admin.product.list');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        $categoryList = [];
        $category  = Category::where('status', '!=', 3)->get();
        if (count($category) > 0) {
            $categoryList =  $category->pluck('title', 'id');
        }
        //dd($category);

        return view('admin.product.product', compact('categoryList'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store()
    {
        #validation
        $this->validation('store');
        $form_inputs = $this->request->except('_token', '_method', 'image', 'image', 'image2', 'image3', 'video', 'company_logo');

        if ($this->request->hasFile('company_logo')) {
            $files = $this->request->file('image');
            // foreach($files as $key=>$image){
            $img_name = uploadFile($files, 'products', null, []);

            $form_inputs['image'] = $img_name;

            //}
        }
        if ($this->request->hasFile('company_logo')) {
            $files = $this->request->file('company_logo');
            // foreach($files as $key=>$image){
            $img_name = uploadFile($files, 'products', null, []);

            $form_inputs['company_logo'] = $img_name;

            //}
        }
        if ($this->request->hasFile('image2')) {
            $files = $this->request->file('image2');
            // foreach($files as $key=>$image){
            $img_name = uploadFile($files, 'products', null, []);

            $form_inputs['image2'] = $img_name;

            //}
        }
        if ($this->request->hasFile('image3')) {
            $files = $this->request->file('image3');
            // foreach($files as $key=>$image){
            $img_name = uploadFile($files, 'products', null, []);

            $form_inputs['image3'] = $img_name;

            //}
        }
        if ($this->request->hasFile('video')) {
            $files = $this->request->file('video');
            // foreach($files as $key=>$image){
            $img_name = uploadFile($files, 'products', null, []);

            $form_inputs['video'] = $img_name;

            //}
        }
        //$form_inputs['category_id'] = decodeC($this->request->input('category_id'));
        Product::create($form_inputs);
        return redirect()->route('admin.product.index')->with('toast', [
            'type' => 'success',
            'title' => 'success',
            'msg' => 'Data added successfully.',
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $id = decodeC($id);
        $data = Product::findOrFail($id);

        $categoryList = [];
        $category  = Category::where('status', '!=', 3)->get();
        if (count($category) > 0) {
            $categoryList =  $category->pluck('title', 'id');
        }

        return view('admin.product.product', compact('data', 'categoryList'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($id)
    {

        $id = decodeC($id);

        #validation
        $this->validation('update', $id);
        $form_inputs = $this->request->except('_token', '_method', 'image', 'image2', 'image3', 'video', 'company_logo');

        $update_data = Product::findOrFail($id);

        if ($this->request->hasFile('company_logo')) {
            $files = $this->request->file('company_logo');
            $img_name = uploadFile($files, 'products', $update_data->company_logo, []);
            $form_inputs['company_logo'] = $img_name;
        }
        if ($this->request->hasFile('image')) {
            $files = $this->request->file('image');
            $img_name = uploadFile($files, 'products', $update_data->image, []);
            $form_inputs['image'] = $img_name;
        }
        if ($this->request->hasFile('image2')) {
            $files = $this->request->file('image2');
            $img_name = uploadFile($files, 'products', $update_data->image2, []);
            $form_inputs['image2'] = $img_name;
        }
        if ($this->request->hasFile('image3')) {
            $files = $this->request->file('image3');
            $img_name = uploadFile($files, 'products', $update_data->image3, []);
            $form_inputs['image3'] = $img_name;
        }
        if ($this->request->hasFile('video')) {
            $files = $this->request->file('video');
            $img_name = uploadFile($files, 'products', $update_data->video, []);
            $form_inputs['video'] = $img_name;
        }


        // $form_inputs['category_id'] = decodeC($this->request->input('category_id'));
        $update_data->update($form_inputs);

        return redirect()->route('admin.product.index')->with('toast', [
            'type' => 'success',
            'title' => 'success',
            'msg' => 'Data updated successfully.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $delete_data = Product::findOrFail(decodeC($id));

        #delete existing file
        if ((!empty($delete_data->company_logo) || !is_null($delete_data->company_logo)) && $delete_data->company_logo !== '') {
            deleteImage('products', $delete_data->company_logo);
        }
        if ((!empty($delete_data->image) || !is_null($delete_data->image)) && $delete_data->image !== '') {
            deleteImage('products', $delete_data->image);
        }
        if ((!empty($delete_data->image2) || !is_null($delete_data->image2)) && $delete_data->image2 !== '') {
            deleteImage('products', $delete_data->image2);
        }
        if ((!empty($delete_data->image3) || !is_null($delete_data->image3)) && $delete_data->image3 !== '') {
            deleteImage('products', $delete_data->image3);
        }
        if ((!empty($delete_data->video) || !is_null($delete_data->video)) && $delete_data->video !== '') {
            deleteImage('products', $delete_data->video);
        }

        /***:- soft delete -:***/
        /* $delete_data->status = '3';
         $delete_data->save();*/

        /***:- hard delete -:***/
        $delete_data->delete();

        return response()->json([
            'status' => 1,
            'toast' => [
                'title' => 'success',
                'msg' => 'Data deleted successfully.',
                'type' => 'success'
            ]
        ]);
    }

    public function validation($type, $id = '')
    {
        switch ($type) {
            case 'store':
            case 'update':
                $rules = [
                    'category_id' => ['required'],
                    'price' => ['required'],
                    'weight' => ['required'],
                    'title' => ['required'],
                    'status' => ['required'],
                    'company_logo' => 'mimes:jpeg,jpg,png|max:5048',
                    'image' => 'mimes:jpeg,jpg,png|max:5048',
                    'image2' => 'mimes:jpeg,jpg,png|max:5048',
                    'image3' => 'mimes:jpeg,jpg,png|max:5048',
                    'video' => 'mimes:mp4,ogx,oga,ogv,ogg,webm | max:100000',
                ];
                $message = [
                    //
                ];
                break;

            default:
                # code...
                break;
        }

        Validator::make($this->request->all(), $rules, $message)->validate();
    }
}
