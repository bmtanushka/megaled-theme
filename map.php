<meta charset="UTF-8">

    <script type="text/javascript" src="http://maps.googleapis.com/maps/api/js?sensor=false"></script>
	<script type="text/javascript">
    //<![CDATA[
	var myLatlng1=new google.maps.LatLng(48.9199111, 24.70936640000002);
var contentString1 = "<span style=\"text-align:center;\"><b>«Аудиторська фірма «ЯН»</b><br/>Товариство з обмеженою відповідальністю.</span>";
	
	
    function load() {
	  var map = new google.maps.Map(document.getElementById("map"), {
        center: myLatlng1,
        zoom: 18,
		
mapTypeControl:true,
		mapTypeControlOptions: {			
		style:google.maps.MapTypeControlStyle.DEFAULT		},
		
zoomControl:false,
		zoomControlOptions: {
		style: google.maps.ZoomControlStyle.DEFAULT		},
		
		
scaleControl:false,
		
		    scaleControlOptions: { 
                position: google.maps.ZoomControlStyle.STANDART
          },
		
		
overviewMapControl:false,
		    overviewMapControlOptions: { 
                opened: true          },
		  
        mapTypeId: 'roadmap'
      });


      // Change this depending on the name of your PHP file

    
	var infowindow1= new google.maps.InfoWindow({
        content: contentString1
    });
    var marker1 = new google.maps.Marker({
        position: myLatlng1,
        map: map,
        title: "«Аудиторська фірма «ЯН»",
		icon: ''
    });

	
    google.maps.event.addListener(marker1, 'click', function() {infowindow1.open(map,marker1)})	
}




    function doNothing() {}
    //]]>

  </script>
    <body onload="load();">
	
  <div class="g_map" style="width:500px; height:450px;margin:0 auto;">
	<div id="map" style="width:100%; height:100%"></div>
</div>
