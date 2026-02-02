<form method="post" id="product-form" class="needs-validation invalid was-validated">
	@csrf
	
	<div id="showerror"></div>
	
	<div class="row">
		<div class="col-xl-8 col-md-12">
			<label class="form-label" for="MProductName">Product Name</label>
			<input name="product_name" id="MProductName" type="text" class="form-control" placeholder="Product Name" required>
		</div>
	</div>	
	
	<div class="row">
		<div class="col-xl-4 col-md-12">
			<label class="form-label" for="MProductQuantity">Quantity</label>
			<input name="quantity" id="MProductQuantity" type="number" class="form-control" placeholder="Quantity" required>
		</div>
		
		<div class="col-xl-4 col-md-12">
			<label class="form-label" for="MProductPrice">Price</label>
			<input name="price" id="MProductPrice" type="number" class="form-control" placeholder="Price" required>
		</div>
		
		<div class="col-xl-12 col-md-12 text-end mt-1">
			<button type="submit" class="btn btn-sm btn-pill btn-primary"><i data-feather='save'></i> Save</button>
		</div>
	</div>
</form>

<script>
    feather.replace({
		width: 14,
		height: 14
	});
	
	var table_id = $('.table-product').find('table').attr('id');
	$('#product-form').on('submit', function (event) {
		event.preventDefault();
		var data = new FormData($("#" + $(this).attr('id'))[0]);
		data.append('dataid', '{{ $dataid }}');
		data.append('dataaction', '{{ $dataaction }}');
		
		$.ajax({
			type: "POST",
			url: "{{ route('productsave') }}",
			processData: false,
			contentType: false,
			dataType: "json",
			data: data,
			beforeSend: function () {
				$("#showerror").html('');
				$("#loadmodalloader").html('<div class="loader-box"><div class="loader-2"></div></div>');
				$("#loadmodalcontent").hide();
			},
			success: function (data) {
				if (data.status == 'success') {
					$('#loadmodal').modal('hide');

					Swal.fire({
						title:data.status,
						text: data.message,
						icon: "success"
					});

					$('#'+table_id).DataTable().ajax.reload();
				}else {	
					$("#showerror").html('<div class="alert alert-danger dark p-1" role="alert">Please fix the following errors <p>' + data.message + '</p></div>');
				}
			},
			complete: function () {
				$("#loadmodalloader").html('');
				$("#loadmodalcontent").show();
			},
			error: function (xhr, ajaxOptions, thrownError) {
				var pesan = xhr.status + " " + thrownError + "\n" + xhr.responseText;
				$("#showerror").html('<div class="alert alert-danger dark p-1" role="alert"><p>' + pesan + '</p></div>');
			},
		});
	});
</script>