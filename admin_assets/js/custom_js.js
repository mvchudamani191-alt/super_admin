$(document).ready(function(){
      // add     
     $('#addMore').on('click',function(){
     	//clone
     	var payementMode = $('#paymentMode').val();
     	alert('payementMode ' + payementMode);
     });
     //change 
     $('#fleet').hide();
     $('#pos').hide();
     $('#bank').hide();
     $('#paytm').hide();
     $('#gpay').hide();
     $('#phonepay').hide();

     $('#paytm').hide();

      $('#paymentMode').change(function(){
     	
     	var payementMode = $('#paymentMode').val();

		switch (payementMode) { 
			case '1': 
				// alert('Payment Mode '+ payementMode); 
				$('#fleet').show();
     $('#pos').hide();
     $('#bank').hide();
     $('#paytm').hide();
     $('#gpay').hide();
     $('#phonepay').hide();
				break;
			case '2': 
				// alert('Payment Mode '+ payementMode);
				 $('#pos').show();
				  $('#fleet').hide();
			     $('#bank').hide();
			     $('#paytm').hide();
			     $('#gpay').hide();
			     $('#phonepay').hide();
				break;
			case '3': 
				// alert('Payment Mode '+ payementMode);
				 $('#bank').show();
				  $('#fleet').hide();
     $('#pos').hide();
     $('#paytm').hide();
     $('#gpay').hide();
     $('#phonepay').hide();
				break;		
			case '4': 
				// alert('Payment Mode '+ payementMode);
				 $('#paytm').show();
				  $('#fleet').hide();
     $('#pos').hide();
     $('#bank').hide();
     $('#gpay').hide();
     $('#phonepay').hide();
				break;
			case '5': 
				// alert('Payment Mode '+ payementMode);
				 $('#gpay').show();
				  $('#fleet').hide();
			     $('#pos').hide();
			     $('#bank').hide();
			     $('#paytm').hide();
			     $('#phonepay').hide();
				break;
			case '6': 
				// alert('Payment Mode '+ payementMode);
				 $('#gpay').hide();
				  $('#fleet').hide();
			     $('#pos').hide();
			     $('#bank').hide();
			     $('#paytm').hide();
			     $('#phonepay').show();
				break;
			default:
				// alert('Default Payment Mode '+ payementMode);
				 $('#fleet').show();
		}
     }).change();
});