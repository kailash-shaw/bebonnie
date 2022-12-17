<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsLetter;
use App\Models\NewsLetterUser;
use App\Models\NewsLetterUserRelation;
use App\Notifications\NewsLetterNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;


class NewsLetterController extends Controller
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
        $data = [];
        if ($this->request->ajax() && $this->request->input('ajaxData') == 1) {
            $data = NewsLetter::where('status', '!=', 3);
            // ->orderBy('gm1.name', 'asc');
            // dd($data->get()->toArray());

            $order = $this->request->input('order');

            if (is_null($order)) {
                $data->orderByRaw('id desc');
            }
            return DataTables::of($data)
                /*:- add new column -:*/
                ->addColumn('action', function ($data) {
                    $action_buttion = '<div  class="text-nowrap btn-action text-center"><a data-toggle="tooltip" data-placement="top"  data-original-title="Edit"
                             href="' . route('admin.news-letter.edit', $data->id) . '" class="btn btn-xs btn-default"><i class="fa fa-edit "></i></a> '
                        . ' <a data-toggle="tooltip" data-placement="top"
                            title="Delete" data-href="' . route('admin.news-letter.destroy', $data->id) . '" class="btn btn-xs btn-default" href="javascript:;" onclick="destroyCategory(this)" ><i class="fa fa-trash "></i></a>'
                        . ' <a data-toggle="tooltip " data-placement="top"
                            title="Assign Users" data-id="' . $data->id . '" data-href="' . route('admin.news-letter.show', $data->id) . '" class="btn btn-xs btn-default assignModal" href="javascript:;" onclick="assignUser(this)" ><i class="fa fa-users "></i></a></div>';

                    return $action_buttion;
                })

                ->editColumn('description', function ($data) {
                    return $data->description ?  Str::limit($data->description, 50, '...') : '';
                })

                /*:- edit column -:*/
                ->editColumn('status', function ($data) {
                    $status = $data->status == '1' ? 'Active' : 'Inactive';
                    $status_color = $data->status == '1' ? 'text-center text-success' : 'text-center text-danger';

                    return  ' <p class="' . $status_color . '">' . $status . '</p>';
                })
                ->rawColumns(['action', 'status', 'description'])

                /*:- add new html column -:*/
                ->filterColumn('status', function ($query, $keyword) {
                    $query->whereRaw("if(status = '1' , 'Active' , IF(status = '2', 'Inactive', null) ) like ?", ["%$keyword%"]);
                })

                ->addIndexColumn()
                ->make(true);
        }

        $data['userList'] = NewsLetterUser::where('status', '1')->get();
        return view('admin.news-letter.list', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.news-letter.news-letter');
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
        $form_inputs = $this->request->except('_token', '_method', 'image');



        NewsLetter::create($form_inputs);
        return redirect()->route('admin.news-letter.index')->with('toast', [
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
        if ($this->request->ajax()) {
            $id = decodeC($id);
            $newsLetterContent = NewsLetter::findOrFail($id);
            $userId = $this->request->input('user_id');
            if (count($userId) > 0) {
                foreach ($userId as $key => $value) {
                    NewsLetterUserRelation::create([
                        'news_letter_user_id' => decodeC($value),
                        'news_letter_id' => $id
                    ]);
                    $user = NewsLetterUser::findOrFail(decodeC($value));
                    $project = [
                        'greeting' => 'Hi, ',
                        'body' => '{!! $newsLetterContent->description !!}',
                        'thanks' => 'Thank you this is from grow&more.com',
                        'actionText' => 'View',
                        'actionURL' => url('/'),
                        'id' => $newsLetterContent->id
                    ];
                    //Notification::send($user, new NewsLetterNotification($project));
                }
            }
        }

        return response()->json([
            'status' => 1,
            'toast' => [
                'title' => 'success',
                'msg' => 'Newsletter assigned successfully.',
                'type' => 'success'
            ]
        ]);
    }


    public function newsLetterUserList()
    {

        if ($this->request->ajax() && $this->request->input('ajaxData') == 1) {
            $data = NewsLetterUser::where('status', '!=', 3);
            $order = $this->request->input('order');
            if (is_null($order)) {
                $data->orderByRaw('id desc');
            }
            return DataTables::of($data)
                /*:- add new column -:*/
                ->addColumn('action', function ($data) {
                    $color = $data->status == '1' ? 'bg-gradient-danger' : 'bg-gradient-success';
                    $action_buttion = '<div  class="text-nowrap btn-action text-center">  <a data-toggle="tooltip" data-placement="top"
                            title="Click here to change status" data-href="' . route('admin.updateUserStatus', $data->id) . '" class="btn btn-xs btn-default ' . $color . '
" href="javascript:;" onclick="destroyCategory(this)" >Change Status</a></div>';

                    return $action_buttion;
                })

                /*:- edit column -:*/
                ->editColumn('status', function ($data) {
                    $status = $data->status == '1' ? 'Active' : 'Inactive';
                    $status_color = $data->status == '1' ? 'text-center text-success' : 'text-center text-danger';

                    return  ' <p class="' . $status_color . '">' . $status . '</p>';
                })
                ->rawColumns(['action', 'status'])

                /*:- add new html column -:*/
                ->filterColumn('status', function ($query, $keyword) {
                    $query->whereRaw("if(status = '1' , 'Active' , IF(status = '2', 'Inactive', null) ) like ?", ["%$keyword%"]);
                })

                ->addIndexColumn()
                ->make(true);
        }

        return view('admin.news-letter.user-list');
    }

    public function updateUserStatus($id)
    {

        $newsLetterUser = NewsLetterUser::findOrFail(decodeC($id));

        $status = 1;
        if ($newsLetterUser->status == '1') {
            $status = '2';
        } elseif ($newsLetterUser->status == '2') {
            $status = '1';
        }
        $newsLetterUser->status = $status;
        $newsLetterUser->save();

        return response()->json([
            'status' => 1,
            'toast' => [
                'title' => 'success',
                'msg' => 'The User status updated successfully.',
                'type' => 'success'
            ]
        ]);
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
        $data = NewsLetter::findOrFail($id);
        return view('admin.news-letter.news-letter', compact('data'));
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
        $form_inputs = $this->request->except('_token', '_method', 'image');

        $update_data = NewsLetter::findOrFail($id);


        $update_data->update($form_inputs);

        return redirect()->route('admin.news-letter.index')->with('toast', [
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
        $delete_data = NewsLetter::findOrFail(decodeC($id));

        #delete existing file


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
                    'title' => ['required'],
                    'subject' => ['required'],
                    'status' => ['required'],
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
