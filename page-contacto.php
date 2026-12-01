<?php get_header() ?>
<aside id="carouselHome2" class="carousel slide" data-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="<?php bloginfo('template_url') ?>/img/contacto.jpg" class="d-block w-100" alt="...">
    </div>
  </div>
</aside>
<main class="container" id="main" role="main">
	<header><h1>Contacto</h1></header>
	<div class="row">
		<div class="col-lg-6">
			<div>			
				<h2 class="h2">Visítanos</h2>
				<div id="map">
					<iframe width="100%" height="400" style="border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q=Global%20Pacific%20S.A.S%2C%20Itag%C3%BCi%2C%20Antioquia&amp;t=m&amp;z=10&amp;output=embed&amp;iwloc=near" title="Mapa de ubicación Global Pacific S.A.S" aria-label="Global Pacific S.A.S, Itagüi, Antioquia"></iframe>
				</div>
			</div>
		</div>
		<div class="col-lg-6">
			<div>			
				<h2 class="h2">Escríbenos</h2>
				<form id="contact-form" method="post" action="/wp-admin/admin-ajax.php">
					<input type="hidden" name="session_id" value="3497652349" />
					<input type="text" name="person_altdrss" placeholder="Additional Commnts" />
					<div class="form-group">
						<label for="person_name">Nombre <span>*</span></label>
						<input type="text" class="form-control" id="person_name" name="person_name" placeholder="Nombre *" />
					</div>
					<div class="form-row">
						<div class="form-group col-md-6">
							<label for="person_email">Email <span>*</span></label>
							<input type="email" class="form-control" id="person_email" name="person_email" placeholder="Email *" />
						</div>
						<div class="form-group col-md-6">
							<label for="person_phone">Teléfono</label>
							<input type="text" class="form-control" id="person_phone" name="person_phone" placeholder="Teléfono" />
						</div>
					</div>
					<div class="form-group">
						<label for="person_message">Mensaje</label>
						<textarea class="form-control" id="person_message" name="person_message" cols="30" rows="10" placeholder="Mensaje..."></textarea>
					</div>
					<button type="submit" class="btn btn-primary btn-block btn-lg">Enviar</button>
				</form>
			</div>
		</div>
	</div>
	<p>Lunes a viernes 8:00 AM a 5:30 PM, <br>
	Sábado 8:00 AM a 12:00 PM.</p>
</main>
<?php get_footer() ?>