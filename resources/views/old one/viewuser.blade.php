@extends('layout')

@section('title')
User detail
@endsection

@section('content')
<table class = "table table-striped table-bordered">
    <tr>
        <th width="80px">Name :</th>
        <td> {{$boys->name}} </td>
    </tr>
    <tr>
        <th>email :</th>
        <td>{{$boys->email}}</td>
    </tr>
    <tr>
        <th>age :</th>
        <td>{{$boys->age}}</td>
    </tr>
    <tr>
        <th>city :</th>
        <td>{{$boys->city}}</td>
    </tr>
    <a href="{{route('boys.index')}} " class="btn btn-danger">Back</a>
</table>
@endsection