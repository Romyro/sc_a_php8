<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
    <title>Galleria Demo 2</title>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta http-equiv="imagetoolbar" content="false">
    <meta name="description" content="">
    <meta name="keywords" content="">
	<link href="css/galleria.css" rel="stylesheet" type="text/css" media="screen">
	<script type="text/javascript" src="funciones/jquery.js"></script>

	<script type="text/javascript" src="funciones/jquery.galleria.js"></script>
	<script type="text/javascript">
		jQuery(function($) {
		
		$('.gallery_demo_unstyled').addClass('gallery_demo'); // adds new class name to maintain degradability
		
		$('ul.gallery_demo').galleria({
			history   : true, // activates the history object for bookmarking, back-button etc.
			clickNext : true, // helper for making the image clickable
			insert    : '#main_image', // the containing selector for our main image
			onImage   : function(image,caption,thumb) { // let's add some image effects for demonstration purposes
				
				// fade in the image & caption
				if(! ($.browser.mozilla && navigator.appVersion.indexOf("Win")!=-1) ) { // FF/Win fades large images terribly slow
					image.css('display','none').fadeIn(1000);
				}
				caption.css('display','none').fadeIn(1000);
				
				// fetch the thumbnail container
				var _li = thumb.parents('li');
				
				// fade out inactive thumbnail
				_li.siblings().children('img.selected').fadeTo(500,0.3);
				
				// fade in active thumbnail
				thumb.fadeTo('fast',1).addClass('selected');
				
				// add a title for the clickable image
				image.attr('title','Next image >>');
			},
			onThumb : function(thumb) { // thumbnail effects goes here
				
				// fetch the thumbnail container
				var _li = thumb.parents('li');
				
				// if thumbnail is active, fade all the way.
				var _fadeTo = _li.is('.active') ? '1' : '0.3';
				
				// fade in the thumbnail when finnished loading
				thumb.css({display:'none',opacity:_fadeTo}).fadeIn(1500);
				
				// hover effects
				thumb.hover(
					function() { thumb.fadeTo('fast',1); },
					function() { _li.not('.active').children('img').fadeTo('fast',0.3); } // don't fade out if the parent is active
				)
			}
		});
	});
	

	</script>
	<style media="screen,projection" type="text/css">
	
	/* BEGIN DEMO STYLE 
	*{margin:0;padding:0}*/
	body{padding:0px;background:white;text-align:center;background:black;color:#bba;font:80%/140% georgia,serif;}
	h1,h2{font:bold 80% 'helvetica neue',sans-serif;letter-spacing:3px;text-transform:uppercase;}
	a{color:#348;text-decoration:none;outline:none;}
	a:hover{color:#67a;}
	.caption{font-style:italic;color:#887;}
	.demo{position:relative;margin-top:0em;}
	.gallery_demo{width:550px;margin:0;}
	.gallery_demo li{width:58px;height:40px;border:1px solid #111;margin: 0px;background:#000;}
	.gallery_demo li div{left:5x}
	.gallery_demo li div .caption{font:italic 0.7em/1.4 georgia,serif;}
	
	#main_image{margin:0 0 0 -170px; height:370px;width:555;background:black; text-align:center; }
	#main_image img{margin-bottom:5px;}
	
	.nav{padding-top:15px;clear:both;font:80% 'helvetica neue',sans-serif;letter-spacing:3px;text-transform:uppercase;}
	
	.info{text-align:left;width:500px;margin:30px auto;border-top:1px dotted #221;padding-top:30px;}
	.info p{margin-top:1.6em;}
	
    </style>

</head>
<body>

   <h1>Fotos</h1>    
   <div class="demo">
	<div id="main_image"></div>
		<ul class="gallery_demo_unstyled">     
            <li><img src="fotos/DSC00010.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00011.png" alt="Foto" title=""></li>
            <li class="active"><img src="fotos/DSC00012.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00013.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00014.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00016.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00017.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00018.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00019.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00020.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00021.png" alt="Foto" title=""></li>    
            <li><img src="fotos/DSC00024.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00025.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00027.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00028.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00029.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00030.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00031.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00032.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00033.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00034.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00035.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00036.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00037.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00039.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00040.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00041.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00042.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00043.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00046.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00047.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00048.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00050.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00051.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00052.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00053.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00054.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00055.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00056.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00057.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00058.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00059.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00060.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00061.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00062.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00063.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00064.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00065.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00066.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00067.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00068.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00069.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00070.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00071.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00072.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00073.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00074.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00075.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00076.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00077.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00078.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00079.png" alt="Foto" title=""></li>
            <li><img src="fotos/DSC00080.png" alt="Foto" title=""></li>
        </ul>
    </div><!--demo2-->
   
</body>
</html>
