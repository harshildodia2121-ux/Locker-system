<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ras Lock</title>
    <style>
        #customers {
          font-family: Arial, Helvetica, sans-serif;
          border-collapse: collapse;
          width: 100%;
        }
        
        #customers td, #customers th {
          border: 1px solid #ddd;
          padding: 8px;
        }
        
        #customers tr:nth-child(even){background-color: #f2f2f2;}
        
        #customers tr:hover {background-color: #ddd;}
        
        #customers th {
          padding-top: 12px;
          padding-bottom: 12px;
          text-align: left;
          background-color: #04AA6D;
          color: white;
        }
        </style>
</head>
<body>

<div style="text-align:center;">
    <h1>Ras Lock</h1>
</div>

<div style="text-align:left;">
    <p>Hi,{{$name}}</p>
</div>

<table id="customers">
  
  @if($status == "0")

  <tr>
      <th>Serial Number</th>
      <th>Provider</th>
      <th>Code</th>
    </tr>
    <tr>
      <td>{{($sno??0)}}</td>
      <td>{{($pr??0)}}</td>
      <td>{{($cd??0)}}</td>
  </tr>   

  @elseif($status == "1")
    <tr>
      <th>Serial Number</th>
      <th>Provider</th>
      <th>Code</th>
      <th>Allocation Date</th>
    </tr>

    <tr>
      <td>{{($sno??0)}}</td>
      <td>{{($pr??0)}}</td>
      <td>{{($cd??0)}}</td>
      <td>{{($date??0)}}</td>
    </tr>
  @endif

 </table>
  
  <div style="text-align:right;padding-right:15px;margin-top:5px;">
    Thank You,<br>
    Ras Lock
  </div>

</body>
</html>