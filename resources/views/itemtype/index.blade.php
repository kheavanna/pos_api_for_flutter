@extends('layouts.app')

@section('title', 'Item Types')
@section('menu-open', 'menu-open')
@section('item-types', 'active')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-1">
        <h1 style="margin-left: 20px;">Item Types</h1>
        <a href="" type="button" class="btn btn-primary" style="margin-right: 25px; border-radius: 100px;">
            <i class="bi bi-plus-lg"></i>
        </a>
    </div>
    <div class="card" style="width: 97%; margin-left: 20px;">
        <div class="card-body">
            <div class="mb-2 d-flex justify-content-end">
                <div style="width: 200px; position: relative;">
                    <input type="text" class="form-control" placeholder="Search..." id="search-input">
                    <button type="button" class="btn btn-primary btn-sm" style="position: absolute; top: 50%; right: 5px; transform: translateY(-50%);" id="search-button" title="Search" onclick="UnitSearch()">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
            <div class="col-xs-12">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover table_report" style="margin-bottom:5px;" id="unit-table">
                        <thead>
                            <tr>
                                <th class="text-left" style="background-color: rgb(50, 49, 49); color: white; width: 10px;">No</th>
                                <th class="text-left" style="background-color: rgb(50, 49, 49); color: white;">Name</th>
                                <th class="text-center" style="background-color: rgb(50, 49, 49); color: white;">Note</th>
                                <th class="text-center" style="background-color: rgb(50, 49, 49); color: white;">Active</th>
                                <th class="text-right" style="background-color: rgb(50, 49, 49); color: white; width: 10px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="unit-table-body">

                                <tr>
                            <td class="text-left">1</td>
                            <td class="text-left">Can</td>
                            <td class="text-center">ttt</td>
                            <td class="text-center">yes</td>
                            <td class="text-right d-flex justify-content-end">
                                <a href="" type="button" class="btn btn-primary btn-sm me-1" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form action="" style="display: inline;">
                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Are you sure you want to delete this unit?')">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
@endsection
