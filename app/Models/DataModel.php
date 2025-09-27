<?php

namespace App\Models;

use DB;
use Illuminate\Database\Eloquent\Model;

class DataModel extends Model
{   
    function getJoinMulti($main,$alt,$alt2,$on,$select=['*']){
        return DB::table($main)->join($alt,$on[0],'=',$on[1])
                                      ->join($alt2,$on[2],'=',$on[3])
                                      ->select($select)
                                      ->get();
    }
    function getJoinWhere($main,$alt,$alt2,$on,$select=['*'],$where){
        return DB::table($main)
        ->where($where)
        ->join($alt,$on[0],'=',$on[1])
        ->join($alt2,$on[2],'=',$on[3])
        ->select($select)
        ->get()->first();
    }
    function getData($table)
    {
        return DB::table($table)->get();
    }
    function getWhere($table, $where)
    {
        return DB::table($table)->where($where)->get()->first();
    }
    function insertData($table, $data)
    {
        return DB::table($table)->insert($data);
    }
    function updateData($table, $data, $where)
    {
        return DB::table($table)->where($where)->update($data);
    }
    function deleteData($table, $where)
    {
        return DB::table($table)->where($where)->delete();
    }
}
