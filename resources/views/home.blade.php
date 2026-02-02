@extends('layouts.app')

@section('content')
	<div class="content-header row">
		<div class="content-header-left col-md-9 col-12 mb-2">
			<div class="row breadcrumbs-top">
				<div class="col-12">
					<h2 class="content-header-title float-start mb-0">Product</h2>
					<div class="breadcrumb-wrapper">
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="{{ route('product') }}">Home</a>
							</li>
							<li class="breadcrumb-item active">List
							</li>
						</ol>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="content-body">
		<section id="home">
			<div class="col-xl-12">
				<div class="card">
					<div class="card-body">
						<div class="text-end mb-1">
							<button onclick='showformproduct("", "Add")' data-bs-toggle="modal" data-bs-target="#loadmodal" data-bs-keyboard="false" data-bs-backdrop="static" class="btn btn-sm btn-pill btn-primary"><i data-feather="plus"></i> Add</button>
						</div>
						<div class="table-responsive table-product">
							<table class="table table-striped text-nowrap" id="table-product">
								<thead>
									<tr>
										<th>Product</th>
										<th>Qty</th>
										<th>Price</th>
										<th>Datetime</th>
										<th>Total</th>
										<th>Action</th>
									</tr>
								</thead>
								<tfoot class="table-info">
									<tr>
										<td colspan="4" class="text-end fw-bold">TOTAL:</td>
										<td id="total" class="fw-bold">0</td>
										<td></td>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>
			</div>
		</section>
	</div>
	
<script>
	function showformproduct(dataid, dataaction) {
        $('#loadmodal').find('.modal-header .modal-title').html('<h3>Form ' + dataaction + ' Product</h3>');

        $.ajax({
			url: "{{ route('productform') }}",
            type: "POST",
            dataType: "html",
            data: {
                dataid: dataid,
                dataaction: dataaction,
				_token: "{{ csrf_token() }}"
            },
            beforeSend: function() {
                $("#loadmodalloader").html('<div class="loader-box"><div class="loader-39"></div></div>');
                $("#loadmodalcontent").html('');
            },
            success: function(data) {
                $("#loadmodalcontent").html(data);
            },
            complete: function() {
                $("#loadmodalcontent").show();
                $("#loadmodalloader").html('');
            },
            error: function(xhr, ajaxOptions, thrownError) {
                var pesan = xhr.status + " " + thrownError + "\n" + xhr.responseText;
                $("#loadmodalcontent").html('<div class="alert alert-danger inverse alert-dismissible fade show m-0" role="alert"><i class="icofont icofont-warning-alt"></i> ' + pesan + '</div>');
            },
        });
    }
	
	
    var table;
	$(document).ready(function() {
		var table_id_product = $('.table-product').find('table').attr('id');
		
		table = $('#' + table_id_product).DataTable({
			"dom": "lrtip",
			"processing": true,
			"oLanguage": {
				"sProcessing": "<div class='loader-box'><div class='loader-39'></div></div>"
			},
			"serverSide": true,
			"lengthMenu": [[10, 100, 250, 500, 1000, -1], [10, 100, 250, 500, 1000, "All"]],
			"columns": [
				{ data: "product_name" },
				{ data: "quantity" },
				{ data: "price" },
				{ data: "datetime" },
				{ 
					data: "total_value",
					render: function(data) {
						return parseFloat(data).toFixed(2);
					}
				},
				{
					data: "id",
					render: function(id) {
						return `<button onclick='showformproduct("${id}", "Update")' data-bs-toggle="modal" data-bs-target="#loadmodal" data-bs-keyboard="false" data-bs-backdrop="static" class="btn btn-sm btn-pill btn-primary"><i data-feather="edit"></i> Update</button>`;
					}
				}
			],
			"ajax": {
				type: 'POST',
				dataType: "json",
				url: "{{ route('productloaddt') }}",
				data: function (d){
					return $.extend({}, d, {
						_token: "{{ csrf_token() }}"
					});
				},
				dataSrc: function (json) {
					return json.data;
				},
				error: function (xhr, ajaxOptions, thrownError) {
					var msg = xhr.status + " " + thrownError + "\n" +  xhr.responseText;
					Swal.fire({
						title:'failed',
						text: msg,
						icon: "error"
					});
				}
			},
			"drawCallback": function (settings) {
				if (feather) {
					feather.replace({ width: 14, height: 14 });
				}

				refreshTotal();
			}, 
			"ordering": false,
			"paging": true,
			"bInfo": true
		});
	});


	function refreshTotal() {
		let total = 0;
		table.column(4, { search: "applied" }).data().each(function (val) {
			total += parseFloat(val);
		});
		$("#total").text(total.toFixed(2));
	}
</script>
@endsection