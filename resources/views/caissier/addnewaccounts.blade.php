@extends('CaissierLayout.master')

@section('title', 'Add New Account - MCB Bank')

@section('content')
<div class="container">
    <div class="card w-100 text-center shadowBlue">
        <div class="card-header">
            New Account Form
        </div>

        @if ( session ('status'))
                    <div class="alert alert-succes">
                        {{ session('status') }}
                    </div>
                @endif


                <ul>
                    @foreach ($errors->all() as $error)
                        <li class="alert alert-danger"> {{ $error }} </li>
                    @endforeach
                </ul>
                
        <div class="card-body bg-dark text-white">
            <form method="POST" action="{{ route('accounts.save') }}" enctype="multipart/form-data">
                @csrf
                <table class="table table-bordered table-sm text-left">
                    <tbody>
                        <tr>
                            <th>Name</th>
                            <td><input type="text" name="name" class="form-control input-sm" required></td>
                            <th>CNIC</th>
                            <td><input type="number" name="cnic" class="form-control input-sm" required></td>
                        </tr>
                        <tr>
                            <th>Account Number</th>
                            <td><input type="text" name="accountNo" readonly value="{{ rand(1000000000, 9999999999) }}" class="form-control input-sm" required></td>
                            <th>Account Type</th>
                            <td>
                                <select class="form-control input-sm" name="accountType" required>
                                    <option value="current" selected>Current</option>
                                    <option value="saving">Saving</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th>City</th>
                            <td><input type="text" name="city" class="form-control input-sm" required></td>
                            <th>Address</th>
                            <td><input type="text" name="address" class="form-control input-sm" required></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><input type="email" name="email" class="form-control input-sm" required></td>
                            <th>Password</th>
                            <td><input type="password" name="password" class="form-control input-sm" required></td>
                        </tr>
                        <tr>
                            <th>Deposit</th>
                            <td><input type="number" name="balance" min="500" class="form-control input-sm" required></td>
                            <th>Source of income</th>
                            <td><input type="text" name="source" class="form-control input-sm" required></td>
                        </tr>
                        <tr>
                            <th>Contact Number</th>
                            <td><input type="number" name="number" class="form-control input-sm" required></td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-center">
                                <button type="submit" class="btn btn-primary btn-sm">Save Account</button>
                                <button type="reset" class="btn btn-secondary btn-sm">Reset</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </form>
        </div>
        <div class="card-footer text-muted">
            MCB Bank
        </div>
    </div>
</div>
@endsection
