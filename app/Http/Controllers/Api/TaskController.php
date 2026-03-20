<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = Task::when($request->get('display') == 'finished', function ($query) use ($request) {
            return $query->whereNotNull('finish_at');
        })
            ->when($request->get('display') == 'unfinished', function ($query) use ($request) {
                return $query->whereNull('finish_at');
            })->orderBy('due_date', 'ASC')->get();

        return response()
            ->json([
                'count' => count($data),
                'data' => $data,
            ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => ['required'],
            'due_date' => ['required'],
        ]);

        if ($validator->fails()) {
            return response()
                ->json([
                    'error' => true,
                    'code' => 422,
                    'errors' => $validator->errors(),
                ], 422);
        }

        $task = new Task();
        $task->title = $request->title;
        $task->due_date = $request->due_date;
        $task->save();

        return response()
            ->json([
                'error' => false,
                'code' => 201,
                'message' => 'Berhasil menambahkan tugas',
            ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Task  $task
     * @return \Illuminate\Http\Response
     */
    public function show(Task $task)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Task  $task
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Task $task)
    {
        $action = $request->action;

        switch ($action) {
            case 'update_status':
                $isFinish = !is_null($task->finish_at);

                $task->finish_at = $isFinish
                    ? null
                    : now();
                $task->save();

                return response()
                    ->json([
                        'status' => true,
                        'message' => $isFinish ? 'Berhasil mengubah status tugas menjadi belum selesai'
                            : 'Berhasil menandai tugas sebagai selesai!',
                    ]);
                break;
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Task  $task
     * @return \Illuminate\Http\Response
     */
    public function destroy(Task $task)
    {
        //
    }
}