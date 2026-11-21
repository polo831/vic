<script>
	$(document).ready(inicializarEventos);

	function inicializarEventos() {
		$(document).on('click', '#agregar', function(e) {	
			let id_producto = $(this).attr('data-producto');
			let talle = $('#talleSeleccionado').val() || $(this).attr('data-talle') || '';
			let color = $('#colorSeleccionado').val() || $(this).attr('data-color') || '';
			let cantidad = 1;

			let esValido = true;

			// Validar talle
			if ($('#grupoTalles').length > 0 && !talle) {
				$('#avisoTalle').removeClass('d-none');
				esValido = false;
			} else {
				$('#avisoTalle').addClass('d-none');
			}

			// Validar color
			if ($('#grupoColores').length > 0 && !color) {
				$('#avisoColor').removeClass('d-none');
				esValido = false;
			} else {
				$('#avisoColor').addClass('d-none');
			}

			// Si no seleccionó talle o color, no avanza la compra
			if (!esValido) {
				$('#avisoGeneral').text('Por favor, selecciona un talle y un color para poder comprar.').removeClass('d-none');
				return false;
			}

			$('#avisoGeneral').addClass('d-none');

			let $btn = $(this);
			$btn.prop('disabled', true);

			$.ajax({
		        url: '#path#carrito/agregar_producto_lista',
		        type: 'POST',
		        dataType: 'json',
		        data: {
		        	id_producto: id_producto,
		        	talle: talle,
		        	color: color,
		        	cantidad: cantidad
		        },
		    })
		    .done(function(response) {
		        if(response.status === true){
					// Actualizar badge visual del carrito
					let $badge = $('.cart-badge-pill');
					if ($badge.length) {
						let actual = parseInt($badge.first().text()) || 0;
						$badge.text(actual + cantidad);
					}

					// Actualizar datos dentro del cartel / modal de Bootstrap
					$('#modalTalleElegido').text(talle);
					$('#modalColorElegido').text(color);

					// Mostrar cartel / modal de Bootstrap (sin alertas nativas del navegador)
					let modalElemento = document.getElementById('modalProductoAgregado');
					if (modalElemento && typeof bootstrap !== 'undefined') {
						let modalBootstrap = bootstrap.Modal.getOrCreateInstance(modalElemento);
						modalBootstrap.show();
					} else if (modalElemento && typeof $ !== 'undefined' && typeof $.fn.modal !== 'undefined') {
						$('#modalProductoAgregado').modal('show');
					} else {
						// Alternativa visual en caso de no encontrar modal
						$('#mensajeExito').removeClass('d-none');
					}

					$btn.prop('disabled', false);
				} else {
					$btn.prop('disabled', false);
					let errorMsg = response.mensaje || 'Error al agregar el producto.';
					$('#avisoGeneral').text(errorMsg).removeClass('d-none');
				}
		    })
		    .fail(function(response) {
				$btn.prop('disabled', false);
		        console.log("Error al procesar la solicitud");
		    });
		});
	}

	function eliminar_de_lista(id_producto) {
		$.ajax({
			url: '#path#carrito/eliminar_lista',
			type: 'POST',
			dataType: 'json',
			data: {id_producto: id_producto},
		})
		.done(function(response) {
			if(response.status == true){
				window.location.reload();
			}
		})
		.fail(function(response) {
			console.log("Error al eliminar producto");
		});
	}

	function cambiar_cantidad(id_item, operacion) {
		$.ajax({
			url: '#path#carrito/actualizar_cantidad',
			type: 'POST',
			dataType: 'json',
			data: {
				id_item: id_item,
				operacion: operacion
			},
		})
		.done(function(response) {
			if (response.status === true) {
				window.location.reload();
			} else {
				let $aviso = $('#avisoCarrito');
				if ($aviso.length) {
					$('#avisoCarritoTexto').text(response.mensaje || 'No se pudo actualizar la cantidad.');
					$aviso.removeClass('d-none');
				} else {
					alert(response.mensaje || 'No se pudo actualizar la cantidad.');
				}
			}
		})
		.fail(function() {
			console.log("Error al actualizar cantidad del carrito");
		});
	}
</script>