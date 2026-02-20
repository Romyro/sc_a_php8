<!DOCTYPE html> 
<html> 
  
<head> 
    <title> 
        Remove all line breaks from 
        a string using JavaScript 
    </title> 
      
    <script> 
    // Method 1 
      
    // Slice and Stitch 
    function remove_linebreaks_ss( str ) { 
        var newstr = ""; 
          
        for( var i = 0; i < str.length; i++ )  
            if( !(str[i] == '\n' || str[i] == '\r') ) 
                    newstr += str[i]; 
                      
        return newstr; 
    }  
      
    // Method 2 
      
    // Regular Expression 
    function remove_linebreaks( str ) { 
        return str.replace( /[\r\n]+/gm, "" ); 
    } 
      
    function removeNewLines() { 
        var sample_str = 
            document.getElementById('raw-text').value; 
          
        console.time();  
          
        // For printing time taken on console. 
        document.getElementById('res-1').innerHTML
                = remove_linebreaks_ss( sample_str ); 
        console.timeEnd(); 
          
        console.time(); 
        document.getElementById('res-2').innerHTML
                = remove_linebreaks( sample_str); 
        console.timeEnd(); 
    } 
    </script> 
</head> 
  
<body> https://www.geeksforgeeks.org/how-to-remove-all-line-breaks-from-a-string-using-javascript/
    <center> 
        <textarea id="raw-text"></textarea> 
        <br> 
      
        <button onclick="removeNewLines()"> 
            Remove Newlines 
        </button> 
      
        <h6>Method 1:</h6> 
        <p id='res-1'></p> 
      
        <h6>Method 2:</h6> 
        <p id='res-2'></p> 
    </center> 
</body> 
  
</html> 