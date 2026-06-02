@extends(backpack_view('blank'))

@section('header')
    <section class="content-header">
        <div class="container-fluid mb-3">
            <h2>Lock Details</h2>
        </div>
    </section>
@endsection



@section('content')

<ul class="nav nav-tabs" id="myTab" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Lock Info</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">Codes</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact-tab-pane" type="button" role="tab" aria-controls="contact-tab-pane" aria-selected="false">Allocation</button>
    </li>
   
  </ul>
  <div class="tab-content" id="myTabContent">
    <div class="tab-pane fade show active mt-3" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
            <table class="table table-bordered " style="width: 47rem;">

            <tr>
                <td colspan="2" align="center">
                    <h5>Lock Info</h5>
                </td>
            </tr>
            <tr>
                <td><b>Serial No</b></td>
                <td>{{ $data->serialno ?? '-' }}</td>
            </tr>
            <tr>
                <td><b>Master Code</b></td>
                <td>{{ $data->mastercode ?? '-' }}</td>
            </tr>
            <tr>
                <td><b>Initial Code</b></td>
                <td>{{ $data->initialcode ?? '-' }}</td>
            </tr>
            <tr>
                <td><b>Provider</b></td>
                <td>{{ $data->provider ?? '-' }}</td>
            </tr>

            <tr>
                <td><b>Location</b></td>
                <td>{{ $data->location ?? '-' }}</td>
            </tr>
            <tr>
                <td><b>Notes</b></td>
                <td>{{ $data->notes ?? '-' }}</td>
            </tr>
    </table>
    </div>
    <div class="tab-pane fade mt-3" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
        <table class="table table-striped" style="width: 30rem;">
            <tr>
                <td><b>Current Code:</b></td>
                <td>{{($code["0"]??0)}}</td>
            </tr>
            <tr>
                <td><b>Last Code:</b></td>
                <td>{{($code["1"]??0)}}</td>
            </tr>
            <tr>
                <td><b>Prior Code:</b></td>
                <td>{{($code["2"]??0)}}</td>
            </tr>
        </table>

        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-12">
                   

                    <button type="button" class="btn btn-success" onclick="document.getElementById('file').click()"
                        style="width: 100%; border-radius: 10px;">
                        <span class="spinner-border d-none"></span>
                        <span class="btn-msg">Upload CSV Code file</span>
                    </button>
                    <input type="file" name="file" class="form-control" id="file" style="display:none"
                        onfocus="focused(this)" onfocusout="defocused(this)" accept=".csv">
                </div>
            </div>
        </div>


    </div>
    <div class="tab-pane fade mt-3" id="contact-tab-pane" role="tabpanel" aria-labelledby="contact-tab" tabindex="0">

        <form id="lockform" method="post">
            <div class="form-group  col-lg-6 col-md-6 col-sm-12">
                <label for="Allocation Date">Allocation Date</label>
                <input type="date" class="form-control date" name="allicationdate" id="dateInput" placeholder="Allocation Date" value="{{ isset($trans->allocation_date) ? $trans->allocation_date : '' }}">
                <span class="text-danger errordate"></span>
            </div>
            <div class="form-group  col-lg-6 col-md-6 col-sm-12">
                <label for="Expiration Date">Expiration Date</label>
                <input type="date" class="form-control date1" name="expirationdate" id="dateInput1" placeholder="Expiration Date" value="{{ isset($trans->expiration_date) ? $trans->expiration_date : '' }}">
                <span class="text-danger errordate1"></span>
            </div>
        
            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                <label for="Customer Email ID">Allocated To</label>
                <input type="text" class="form-control name" name="name" placeholder="Customer Name" value="{{($trans->name??'')}}">
                <span class="text-danger errorname"></span>
                
            </div>

            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                <label for="Customer Email ID">Customer Email ID</label>
                <input type="email" class="form-control email" name="email" placeholder="Customer Email ID" value="{{($trans->email??'')}}">
            
                <span class="text-danger erroremail"></span>
            </div>
            
            
            
            <div class="text-start">
                
                <button class="btn btn-dark  sendemail" type="button">
                    <span class="spinner-border d-none a1"></span>
                    <span class="btn-msg a2">Allocate & Email</span>
                </button>
               
              </div>
     
            
        </form>

    </div>
    
</div>


@endsection


@push('after_styles')
    <link rel="stylesheet" href="{{ asset('/css/style.css') }}">
@endpush


@push('after_scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>

    <script>

        
        function checknew()
        {
            var valid=false;
            var valid1=false;

            var oldname="{{$trans->name??''}}";
            var oldemail="{{$trans->email??''}}";

            var newname = $('.name').val();
            var newemail = $('.email').val();
            var allocationdate = document.getElementById('dateInput').value;

            var expirationdate = document.getElementById('dateInput1').value;

            if(allocationdate == '')
            {
                $(".errordate").text('Please enter a date');
            }
            else
            {
                $(".errordate").text('');
            }

            if(expirationdate == '')
            {
                $(".errordate1").text('Please enter a date');
            }
            else
            {
                $(".errordate1").text('');
            }

            var letters = /^[A-Za-z\s]+$/;

            if (newname.match(letters)) {
                
                valid=true;
                $(".errorname").text('');
            } else {
                valid=false;
                $(".errorname").text('Name Is Required');
            }

            var letters =/^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (newemail.match(letters)) {
                valid1=true;
                $(".erroremail").text('');
             } else {
                valid1=false;
                $(".erroremail").text('Email Is Invalid');
             }

             if(valid==true && valid1==true)
             {
                    if(oldname == newname && oldemail == newemail)
                    {
                        assign_old();
                    }
                    else
                    {
                        assig_new();
                    }
             }
         }


    $(".sendemail").on("click",function(){
        checknew();
    });

     function assign_old()
     {
        var status=0;
        var id="{{$data->id}}";   
             $.ajax({
                url:"{{ route('sent.emails') }}",
                type:"post",
                data:{
                    "id":id,
                    "status":status
                    
                },
                beforeSend: function() {
                        $(".a1").removeClass('d-none');
                        $(".a2").addClass('d-none');
                    },
                success:function(data)
                {

                    console.log(data);
                    if(data["status"]==100)
                    {
                        $(".a1").addClass('d-none');
                         $(".a2").removeClass('d-none');
                        new Noty({
                                    type: "success",
                                    text: "Email Sent Successfully!",
                                }).show();
                    }
                    else
                    {
                        $(".a1").addClass('d-none');
                        $(".a2").removeClass('d-none');
                        new Noty({
                                    type: "danger",
                                    text: "Email Sent Not Successfully!",
                                }).show();
                    }
                },
                error: function(error) {
                    $(".a1").addClass('d-none');
                   $(".a2").removeClass('d-none');
                    new Noty({
                                    type: "danger",
                                    text: "Email Sent Not Successfully!",
                                }).show();
                }
             });
     }


     function assig_new()
     {
        var status=1;
            var id="{{$data->id}}";   
             $.ajax({
                url:"{{ route('sent.emails') }}",
                type:"post",
                data: $("#lockform").serialize() + "&id=" + id +"&status=" + status ,
                beforeSend: function() {
                        $(".a1").removeClass('d-none');
                        $(".a2").addClass('d-none');
                    },
                success:function(data)
                {
                    if(data["status"]==100)
                    {
                        $(".a1").addClass('d-none');
                        $(".a2").removeClass('d-none');
                        new Noty({
                                    type: "success",
                                    text: "Email Sent Successfully!",
                                }).show();

 
                    }
                    else if(data["status"]==200)
                    {
                        $(".a1").addClass('d-none');
                        $(".a2").removeClass('d-none');
                        new Noty({
                                    type: "danger",
                                    text: "Email Sent Not Successfully!",
                                }).show();
                               
                    }

                    else if(data["status"]==300)
                    {
                        $(".a1").addClass('d-none');
                        $(".a2").removeClass('d-none');
                        new Noty({
                                    type: "danger",
                                    text: "Code Not Available",
                                }).show();
                               
                    }
                },
                error: function(error) {
                    $(".a1").addClass('d-none');
                   $(".a2").removeClass('d-none');
                    new Noty({
                                    type: "danger",
                                    text: "Email Sent Not Successfully!",
                                }).show();
                               
                }
             });
     }


        document.addEventListener('DOMContentLoaded', function() {
            var input = document.getElementById('file');

            input.onclick = function() {
                this.value = null;
            };
            input.onchange = function() {
                var id = "{{ $data->id }}";

                
                var fileInput = $("#file")[0];
                var file = fileInput.files[0];
                var formData = new FormData();
                formData.append("file", file);
                formData.append("lock_id", id);
                formData.append("_token", $('meta[name="csrf-token"]').attr('content'));

                $.ajax({
                    url: "{{ backpack_url('csv-upload') }}",
                    type: "post",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $(".spinner-border").removeClass('d-none');
                        $(".btn-msg").addClass('d-none');
                    },
                    success: function(data) {
                        if ($.isEmptyObject(data.error)) {
                            if (data["status"] == 100) {
                                $(".spinner-border").addClass('d-none');
                                $(".btn-msg").removeClass('d-none');

                                new Noty({
                                    type: "success",
                                    text: "Code Save Successfully.",
                                }).show();
                            } else if (data["status"] == 200) {
                                $(".spinner-border").addClass('d-none');
                                $(".btn-msg").removeClass('d-none');

                                new Noty({
                                    type: "danger",
                                    text: "Csv File Not Proper Try Again",
                                }).show();
                            } else if (data["status"] == 300) {
                                $(".spinner-border").addClass('d-none');
                                $(".btn-msg").removeClass('d-none');

                                new Noty({
                                    type: "danger",
                                    text: "Csv File Is Empty",
                                }).show();
                            } else {
                                $(".spinner-border").addClass('d-none');
                                $(".btn-msg").removeClass('d-none');

                                new Noty({
                                    type: "danger",
                                    text: "Code Save Not Successfully.",
                                }).show();
                            }
                        } else {
                            printErrorMsg(data.error);

                            $(".spinner-border").addClass('d-none');
                                $(".btn-msg").removeClass('d-none');

                                new Noty({
                                    type: "danger",
                                    text: `${data.error}`,
                                }).show();

                        }

                    },
                    error: function(error) {
                        $(".spinner-border").addClass('d-none');
                        $(".btn-msg").removeClass('d-none');

                        new Noty({
                            type: "danger",
                            text: "Code Save Not Successfully.",
                        }).show();
                    }

                });
            };
        });

      
    </script>
@endpush


