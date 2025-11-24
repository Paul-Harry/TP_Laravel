@extends('CaissierLayout.master')

@section('title', 'Feedback - MCB Bank')

@section('content')
  <div class="card shadowBlue">
    <div class="card-header">
      Feedback
    </div>
    <div class="card-body">
      <form>
        <div class="form-group">
          <label>Your Message</label>
          <textarea class="form-control" rows="5" placeholder="Enter your feedback..."></textarea>
        </div>
        <button class="btn btn-success btn-block">Send Feedback</button>
      </form>
    </div>
  </div>
@endsection
