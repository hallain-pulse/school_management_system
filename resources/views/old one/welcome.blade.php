@extends('layout')

@section('title')
All user data
@endsection

@section('content')
<a href="{{ route('boys.create')}} " class="btn btn-success btn-sm mb-3">Add New User</a>
                <table class="table table-striped table-bordered">
                    <th>Id</th>
                    <th>Name</th>
                    <th>email</th>
                    <th>Age</th>
                    <th>City</th>
                    <th>View</th>
                    <th>delete</th>
                    <th>Update</th>

                @foreach ($boys as $user)
                    <tr>
                        <td>{{$user->id}}</td>
                        <td>{{$user->name}}</td>
                        <td>{{$user->email}}</td>
                        <td>{{$user->age}}</td>
                        <td>{{$user->city}}</td>
                        <td><a href=" {{ route('boys.show',$user->id)}} " class="btn btn-success btn-sm mb-3">View</a></td>
                        <td>
                            <form action ="{{ route('boys.destroy', $user->id)}}" method = "POST">
                            @csrf
                            @method('DELETE')
                                <button type="submit" class="btn btn-success btn-sm mb-3">Delete</button>
                            </form>
                            
                        </td>
                        <td><a href="{{ route('boys.edit',$user->id)}}" class="btn btn-success btn-sm mb-3">Update</a></td>
                    </tr>

                @endforeach

                </table>
                <div class="mt-4">

                    {{ $boys->links() }}
                </div>
                
@endsection