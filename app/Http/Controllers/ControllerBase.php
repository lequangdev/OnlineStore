<?php

namespace App\Http\Controllers;

use Illuminate\Console\View\Components\Task;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ControllerBase
{
    protected $model;   
    // get all
    public function getAll()
    {
        return response()->json($this->model::all());
    }

    // get theo id
    public function getById($id)
    {
        $item = $this->model::find($id);
        if (!$item) {
            return response()->json(['error' => 'Not found'], 404);
        }

        return response()->json($item);
    }

    // create một
    public function create(Request $request)
    {
        $data = $request->all();
        $primaryKey = (new $this->model)->getKeyName(); 
        $data[$primaryKey] = (string) Str::uuid();
        $item = $this->model::create($data);
        return response()->json([
            'message' => 'Thêm thành công!',
            'data'    => $item
        ], 201);
    }
    // create nhiều
    public function createMany(Request $request)
    {
        $data = $request->all();
        $primaryKey = (new $this->model)->getKeyName();
        foreach ($data as &$row) {
            if (empty($row[$primaryKey])) {
                $row[$primaryKey] = (string) Str::uuid();
            }
        }
        $this->model::insert($data);
        return response()->json([
            'message' => 'Thêm thành công!',
            'data'    => $data
        ], 201);
    }

    public function deleteById($id)
    {
        $model = new $this->model;
        $primaryKey = $model->getKeyName();
    
        $deleted = $this->model::where($primaryKey, $id)->delete();
    
        if ($deleted) {
            return response()->json(['message' => 'Xóa thành công!']);
        } else {
            return response()->json(['error' => 'Không tìm thấy'], 404);
        }
    }

    public function updateById(Request $request, $id)
    {
        $model = new $this->model;
        $primaryKey = $model->getKeyName();
        $record = $this->model::where($primaryKey, $id)->first();
        if (!$record) {
            return response()->json(['error' => 'Không tìm thấy bản ghi'], 404);
        }
        $data = $request->except($primaryKey);
        $record->update($data);
        return response()->json([
            'message' => 'Cập nhật thành công!',
            'data'    => $record
        ]);
    }
}
