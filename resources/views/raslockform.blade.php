
<!DOCTYPE html>
<html>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>RAS Locks</title>  
<style>
* {
  box-sizing: border-box;
}

body {
  background-color: #f1f1f1;
}

#regForm {
  background-color: #ffffff;
  margin: 100px auto;
  font-family: Raleway;
  padding: 40px;
  width: 50%;
  min-width: 300px;
}

h1 {
  text-align: center;  
}

input {
  padding: 10px;
  width: 100%;
  font-size: 17px;
  font-family: Raleway;
  border: 1px solid #aaaaaa;
}


.tab {
  display: none;
}

button {
  background-color: cornflowerblue;
  color: #ffffff;
  border: none;
  padding: 10px 20px;
  font-size: 17px;
  font-family: Raleway;
  cursor: pointer;
  border-radius: 10px;
}

button:hover {
  opacity: 0.8;
}

/* #prevBtn {
  background-color: indianred;
} */

/* Make circles that indicate the steps of the form: */
.step {
  height: 15px;
  width: 15px;
  margin: 0 2px;
  background-color: #bbbbbb;
  border: none;  
  border-radius: 50%;
  display: inline-block;
  opacity: 0.5;
}

.step.active {
  opacity: 1;
}

/* Mark the steps that are finished and valid: */
.step.finish {
  background-color: #04AA6D;
}
.error{
    color:red;
}

div {
    margin-bottom: 15px;
    padding: 4px 12px;
}


.success {
    background-color: #ddffdd;
    border-left: 6px solid #4CAF50;
    width: 300px;
    border-radius: 8px;
    border-radius: 8px;
    padding-top: 15px;
}

.err{
    color: #721c24;
    background-color: #f8d7da;
    border-color: #f5c6cb;
    width: 280px;
    border-radius: 8px;
    padding-top: 15px;
}
@media only screen and (max-width: 643px) {
  button {
   font-size: 12px;
  }
}

#notificationss {
  display: none;
  padding: 10px;
  right: 0px; 
  position: absolute; 
  transform: translate(-50%, -50%);
  z-index: 9999;
  padding:12px;


    
}
.reset{
     background-color: transparent;
    color: currentColor;
    border: 1px solid black;
    padding: 0px;
    padding-left: 10px;
    padding-right: 10px;
    padding-top: 1px;
    float: right;
}

</style>
<body>
  <div id="notificationss">Text copied to clipboard</div>
  <div class="success d-none">
  
  </div> 

  <div class="err d-none">
    
  </div> 
 
<form id="regForm" method="post">
  <button type="button" class="reset"  onclick="resetform()"><i class="bi bi-x-lg"></i></button>

  <h1>RAS Lock</h1>
 
  <div class="tab"> 1.Check Availability

  <input type="text" name="daterange" class="form-control mb-3 mt-3" id="daterange">
  
  <select class="form-select sel-section" name="lock" aria-label="Default select example" class="w-50">
  <option selected disabled>lock</option>  
  </select>
    <span class='error d-none mt-3'></span><br>
  </div>
  <div class="tab">2.Enter Customer Info
    <input type="text"  name="name" class="form-control name mt-3" placeholder="Enter Name" onkeyup="myname()">
    <span class='error d-none mt-3'></span><br>
    <input type="email"  name="email" class="form-control email" placeholder="Enter Email">
    <span class='error d-none mt-3'></span><br>  
    <p id="w-name" class="d-none"></p>
  </div>


<div class="tab">3.Lock Allocation Info
  <table class="table table-striped table-striped mt-3">
    <thead>
        <tr>
            <th>Serial Number</th>
            <th>Provider</th>
            <th>Current Code</th>
        </tr>
    </thead>
    <tbody class="showlock">

    </tbody>
    </table>
    <div class="text-center">
      <button class="btn btn-primary copy" type="button">Copy</button>
      <button class="btn btn-dark sendemail" type="button"> 
          <span class="spinner-border d-none"></span>
          <span class="btn-msg">Email Me</span>
      </button>
      
    </div>
</div>


  <div class="d-flex justify-content-between">
    <div class="d-flex">
      <button type="button" id="prevBtn" onclick="nextPrev(-1)" class="btn btn-success">Previous</button>
    </div>
    <div class="d-flex">
      <div class="ml-auto"></div>
      <button type="button" id="nextBtn" onclick="nextPrev(1)" class="btn btn-dark">Next</button>
    </div>
  </div>



  <!-- Circles which indicates the steps of the form: -->
  <div style="text-align:center;margin-top:40px;">
    <span class="step"></span>
    <span class="step"></span>
    <span class="step"></span>
   
  </div>
</form>
<script src="https://code.jquery.com/jquery-3.7.0.js" integrity="sha256-JlqSTELeR4TLqP0OG9dxM7yDPqX1ox/HfgiSLBj8+kM=" crossorigin="anonymous"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

<script>

var allocationDate='';
var expirationDate='';

function resetfield()
{
  $('#daterange').val('');
  $('#daterange').data('daterangepicker').setStartDate(moment());
  $('#daterange').data('daterangepicker').setEndDate(moment());
  

  $('.sel-section').val('');
  $('.name').val('');
  $('.email').val('');

  
  var tbl='<option value="0" disabled selected>Select Lock</option>';
  $(".sel-section").html(tbl);

  allocationDate='';
  expirationDate='';
}

var tbl='<option value="0" disabled selected>Select Lock</option>';
$(".sel-section").html(tbl);

$(function() {
  $('input[name="daterange"]').daterangepicker({
    opens: 'left'
  }, function(start, end, label) {
    var start=start.format('YYYY-MM-DD');
    var end=end.format('YYYY-MM-DD');
    allocationDate=start;
    expirationDate=end;

    $.ajax({
            url: "{{ route('showlock') }}",
            type:"get",
            data:{
              "start":start,
              "end":end
            },
            success:function(data)
            {
                var tblprint='';
                tblprint+='<option value="0" disabled selected>Select Lock</option>';
                $.each(data,function(index,value){
                    tblprint+=`<option value=${value["id"]}>${value["serialno"]}-${value["provider"]}</option>`;
                });
                $(".sel-section").html(tblprint);
            }
    });

 
 
  });
});





var chkstatus=0;
  function myname()
  {
    $("#w-name").text($(".name").val());
  }

$(".reset").addClass('d-none');

$(".sendemail").click(function(){
    var name=$(".name").val();
    var email=$(".email").val();
    var serial = $(document).find('table').find('tbody').find('.f-serial').text();
    var provider = $(document).find('table').find('tbody').find('.f-provider').text();
    var code = $(document).find('table').find('tbody').find('.f-code').text();

    var dataObject = {
      name:name,
      email: email,
      serial: serial,
      provider: provider,
      code: code
    };

   
    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
  });
    $.ajax({
      url:"{{ route('sent.email') }}",
      type:"post",
      data:dataObject,
      beforeSend: function() {
                        $(".spinner-border").removeClass('d-none');
                        $(".btn-msg").addClass('d-none');
                    },
      success:function(data)
      {
        if(data["status"]=="100")
        {
          $(".spinner-border").addClass('d-none');
          $(".btn-msg").removeClass('d-none');

          $("#notificationss").css({
          "background-color": "#ddffdd",
          "border-left": "6px solid #4CAF50"
      });

          showNotification1('Email sent successfully!');
        }
        else
        {
          $(".spinner-border").addClass('d-none');
          $(".btn-msg").removeClass('d-none');
          $("#notificationss").css({
          "background-color": "#e15f5f",
          "border-left": "6px solid #4CAF50"
      });

          showNotification1('Email sent Not successfully!');
        }
      },
      error: function(error) {
          $(".spinner-border").addClass('d-none');
          $(".btn-msg").removeClass('d-none');
          $("#notificationss").css({
          "background-color": "#e15f5f",
          "border-left": "6px solid #4CAF50"
      });
          showNotification1('Email sent Not successfully!');
      }
    });
});



  $('.copy').click(function() {
    var serial = $(document).find('table').find('tbody').find('.f-serial').text();
    var provider = $(document).find('table').find('tbody').find('.f-provider').text();
    var code = $(document).find('table').find('tbody').find('.f-code').text();
    
    var clipboardContent = "Serial No: " + serial + "\nProvider: " + provider + "\nCode: " + code;
    
    var textarea = document.createElement('textarea');
    textarea.value = clipboardContent;
    textarea.style.position = 'fixed'; // Ensures the element is not visible
    document.body.appendChild(textarea);
    
    textarea.select();
    document.execCommand('copy');
    
    document.body.removeChild(textarea);
    
    showNotification1('Text copied to clipboard');
  });


  
  function showNotification1(message) {
    var notification = $('#notificationss');
    $("#notificationss").css({
          "background-color": "#ddffdd",
          "border-left": "6px solid #4CAF50"
      });
    notification.text(message);
    notification.fadeIn().delay(2000).fadeOut();
  }

$('.success').addClass('d-none');
function showNotification() {
  $(".success")
    .fadeIn()
    .css({ right: -1000, position: "absolute" })
    .animate({ right: 0 }, 1000, function() {
      // Delay the fadeOut for 8 seconds
      setTimeout(function() {
        $(".success").fadeOut('slow');
      
      },2000);
    });
}



 $('.err').addClass('d-none');

 function showNotifications() {
  $(".err")
    .fadeIn()
    .css({ right: -1000, position: "absolute" })
    .animate({ right: 0 }, 1000, function() {
      // Delay the fadeOut for 8 seconds
      setTimeout(function() {
        $(".err").fadeOut('slow');
       
      }, 2000);
    });
}

var currentTab = 0; 
showTab(currentTab);



function showTab(n) {

  
  if( n==0 || n==1 || n==2)
  {
    var x = document.getElementsByClassName("tab");
    x[n].style.display = "block";
  }
 



  if (n == 0) {
    document.getElementById("prevBtn").style.display = "none";
  } else {
    document.getElementById("prevBtn").style.display = "inline";
  }
 
  
  if(n == 0)
  {
    $(".reset").addClass('d-none');
      document.getElementById("nextBtn").innerHTML = "Check Availability";
  }
  else if(n == 1)
  {
    $(".reset").addClass('d-none');
    document.getElementById("nextBtn").innerHTML = "Proceed";
   
  }
  else if(n == 2)
  {
    $(".reset").removeClass('d-none');
    document.getElementById("nextBtn").innerHTML = "Complete";

  }
  else if(n==3)
  {
   
    document.getElementById("prevBtn").style.display = "none";
  }


  fixStepIndicator(n)
}

function nextPrev(n) {
 
 var x = document.getElementsByClassName("tab");

  if (n == 1 && !validateForm()) return false;

  x[currentTab].style.display = "none";
  
  currentTab = currentTab + n;


 
  if(currentTab == 2 &&  chkstatus==0)
  {
    $("#nextBtn").addClass('save');
  }
 
  if(currentTab == 3)
  {
    chkstatus=0;
    currentTab=0;
    showTab(0);
    resetfield();

  }
  
 showTab(currentTab);

}




function resetform()
{
  location.reload();
}


$(document).on("click", ".save", function() {
 $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
  
  var formData = $("#regForm").serializeArray();
formData.push({ name: 'allocationDate', value: `${allocationDate}` });
formData.push({ name: 'expirationDate', value: `${expirationDate}` });


  $.ajax({
    url: "{{ route('savetransaction') }}",
    type: "post",
    data: formData,
    success: function(data) {
      if (data["status"] == 100) {
        var code = $(document).find('table').find('tbody').find('.f-code').text();
        var name=$("#w-name").text();
        var msg = `<p>This Code ${code} allocate to ${name}`;
        
        $('.success').removeClass('d-none');
        $('.success').html(msg);
        $("#nextBtn").removeClass('save');
        showNotification();
        chkstatus=1;
      
     
      } else if(data["status"] == 200) {
        $('.err').removeClass('d-none');
        showNotifications();
     
        $("#nextBtn").removeClass('save');
        var msg = `<p>something went wrong</p>`;
        $('.err').html(msg);
        chkstatus=0;
      }
      else if(data["status"] == 300) {
        $('.err').removeClass('d-none');
        showNotifications();
      
        $("#nextBtn").removeClass('save');

        var msg = `<p>Code Not Available</p>`;
        $('.err').html(msg);
        chkstatus=0;
      
      }
    },
    error: function(error) {
      $('.err').removeClass('d-none');
        showNotifications();
        $("#nextBtn").removeClass('save');
        var msg = `<p>something went wrong</p>`;
        $('.err').html(msg);
        chkstatus=0;
    }
  });
});






function validateForm() {
 
  var x, y, i, valid = true;
  x = document.getElementsByClassName("tab");
  y = x[currentTab].getElementsByTagName("input");
  z = x[currentTab].getElementsByTagName("select");


  for (i = 0; i < y.length; i++) {
   
    
    if (y[i].name == "name") {

        var letters = /^[A-Za-z\s]+$/;

        if (y[i].value.match(letters)) {
            $(y[i]).next('.error').addClass('d-none');

        } else {
            valid = false;
            $(y[i]).next('.error').removeClass('d-none');
            $(y[i]).next('.error').text('Name Is Required');
            $(y[i]).next('.error').removeClass('d-none');
        }
    }


    if (y[i].name == "email") {

      var letters =/^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      if (y[i].value.match(letters)) {
          $(y[i]).next('.error').addClass('d-none');

      } else {
          valid = false;
          $(y[i]).next('.error').removeClass('d-none');
          $(y[i]).next('.error').text('Email Is Invalid');
          $(y[i]).next('.error').removeClass('d-none');
      }
   }
  


    if (y[i].value == "") {
     
      y[i].className += " invalid";
      
      valid = false;
    }
  }

    for (i = 0; i < z.length; i++) {
                if (z[i].name == "lock") {


                    if (z[i].value == 0) {
                        valid = false;
                        $(z[i]).next('.error').removeClass('d-none');
                        $(z[i]).next('.error').text('Lock Is Required');
                        $(z[i]).next('.error').removeClass('d-none');

                    } else {
                        $(z[i]).next('.error').addClass('d-none');

                    }
                }

            }

  
  if (valid) {
    document.getElementsByClassName("step")[currentTab].className += " finish";
  }
  return valid; // return the valid status
}

function fixStepIndicator(n) {
  // This function removes the "active" class of all steps...
  var i, x = document.getElementsByClassName("step");
  for (i = 0; i < x.length; i++) {
    x[i].className = x[i].className.replace(" active", "");
  }
  //... and adds the "active" class on the current step:
  x[n].className += " active";
}



        var lockid=$('.sel-section option:selected').val();

        var code='';
        $('.sel-section').change(function(){
            var lockid=$('.sel-section').val();
            $.ajax({
                url:"{{ route('lockfetch') }}",
                type:"get",
                data:{
                    "lockid":lockid
                },
                success:function(data)
                {
                  if($(".name").val() == '')
                  {
                    $("#w-name").text('');
                   
                  }
                  else
                  {
                    $("#w-name").text($(".name").val());
                  }
                 var tblprint='';
                  
                    $.each(data,function(index,value){
                        tblprint+=`<tr>
                                    <td class='f-serial'>${value["serialno"]}</td>
                                    <td class='f-provider'>${value["provider"]}</td>
                                    <td class='f-code'>${value["code_value"]}</td>
                                    </tr>
                                    `;
                        code=value["code_value"];
                    });

                   $(".showlock").html(tblprint);
                }
            });
     });
        
 
  
 
   
    
</script>

</body>
</html>
