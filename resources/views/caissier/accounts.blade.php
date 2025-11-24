@extends('CaissierLayout.master')

@section('title', 'Accounts - MCB Bank')

@section('content')
    <div class="card w-100 text-center shadowBlue">
        <div class="card-header">
            All Accounts user
        </div>
        <div class="card-body">
            <table class="table table-bordered table-sm bg-dark text-white">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Holder Name</th>
                        <th>Account Type</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach (\App\Models\User::all() as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->role }}</td>
                            <td>
                                <a href="" class='btn btn-primary btn-sm'
                                    data-toggle='tooltip' title="Send notice">modifier</a>
                                <form action="{{ route('caissier.destroy', $user->id)}}" method="POST"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" data-toggle="tooltip"
                                        title="Delete" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card-header">
            All Accounts
        </div>
        <div class="card-body">
            <table class="table table-bordered table-sm bg-dark text-white">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>CNIC</th>
                        <th>NAME</th>
                        <th>Account No</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach (\App\Models\Account::all() as $account)
                        <tr>
                            <td>{{ $account->id }}</td>
                            <td>{{ $account->cnic }}</td>
                            <td>{{ $account->name }}</td>
                            <td>{{ $account->account_no }}</td>
                            <td>
                                <a href="" class='btn btn-primary btn-sm'
                                    data-toggle='tooltip' title="Send notice">modifier</a>
                                <form action="{{ route('caissier.destroy', $user->id)}}" method="POST"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" data-toggle="tooltip"
                                        title="Delete" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card-footer text-muted">
            MCB Bank
        </div>
    </div>
@endsection
