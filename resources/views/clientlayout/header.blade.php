  <!-- start navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <a class="navbar-brand" href="#">
        <img src="front_end/images/logo.png" width="30" height="30" class="d-inline-block align-top" alt="">
        MCB Bank  
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
            <li class="nav-item ">
                <a class="nav-link active" href="{{url('home')}}">Home <span class="sr-only">(current)</span></a>
            </li>
            <li class="nav-item ">  <a class="nav-link" href="{{url('account')}}">Accounts</a></li>
            <li class="nav-item ">  <a class="nav-link" href="{{url('Astatement')}}">Account Statements</a></li>
            <li class="nav-item ">  <a class="nav-link" href="{{url('transfert')}}">Funds Transfer</a></li>
            </ul>
            <form class="form-inline my-2 my-lg-0">
                <a href="" class="btn btn-outline-success" data-toggle="tooltip" title="Your current Account Balance">Acount Balance : Rs.16200</a>  
                <a href="{{url('account')}}" data-toggle="tooltip" title="Account Summary" class="btn btn-outline-primary mx-1" ><i class="fa fa-book fa-fw"></i></a> 
                <a href="{{url('notice')}}" data-toggle="tooltip" title="View Notice" class="btn btn-outline-primary mx-1" ><i class="fa fa-envelope fa-fw"></i></a> 
                <a href="{{url('feeback')}}" data-toggle="tooltip" title="Help?" class="btn btn-outline-info mx-1" ><i class="fa fa-question fa-fw"></i></a> 
                <a href="{{url('home')}}" data-toggle="tooltip" title="Logout" class="btn btn-outline-danger mx-1" ><i class="fa fa-sign-out fa-fw"></i></a>    
            </form>    
        </div>
    </nav><br><br><br>
    <!-- end navbar -->