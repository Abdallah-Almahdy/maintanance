<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\customersRequest;
use App\Http\Requests\maintenanceCenterRequest;
use App\Models\customeres;
use App\Models\maintenance_centers;
use App\Models\transactions_names;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;

class transactionsNamesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = transactions_names::all();
        return view('admin.transactions_names.index', ['data' => $data]);
    }
}

/**
 * Store a newly created resource in storage.
 */

