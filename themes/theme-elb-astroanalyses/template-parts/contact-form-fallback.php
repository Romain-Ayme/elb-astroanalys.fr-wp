<?php
/**
 * Fallback contact form when Contact Form 7 is not active.
 *
 * @package ELB_Astroanalyses
 */
?>
<form class="elb-contact-form fallback" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
	<input type="hidden" name="action" value="elb_contact_fallback">
	<?php wp_nonce_field( 'elb_contact_fallback', 'elb_contact_nonce' ); ?>
	<div class="form-row form-row-half">
		<div class="form-field">
			<label for="elb-prenom">Prénom *</label>
			<input type="text" id="elb-prenom" name="prenom" required placeholder="Votre prénom">
		</div>
		<div class="form-field">
			<label for="elb-nom">Nom *</label>
			<input type="text" id="elb-nom" name="nom" required placeholder="Votre nom">
		</div>
	</div>
	<div class="form-field">
		<label for="elb-email">Email *</label>
		<input type="email" id="elb-email" name="email" required placeholder="Votre email">
	</div>
	<div class="form-field">
		<label for="elb-seance">Choix de séance *</label>
		<select id="elb-seance" name="seance" required>
			<option value="">Sélectionnez le type de séance</option>
			<option value="Conseil - 45 min - 70€">Conseil - 45 min - 70€</option>
			<option value="Etude du thème - 1h30 - 130€">Etude du thème - 1h30 - 130€</option>
			<option value="Suivi - 3x45 min - Me contacter">Suivi - 3x45 min - Me contacter</option>
		</select>
	</div>
	<div class="form-field">
		<label for="elb-lieu">Lieu de Naissance *</label>
		<input type="text" id="elb-lieu" name="lieu" required placeholder="Ville, Pays">
	</div>
	<div class="form-row form-row-half">
		<div class="form-field">
			<label for="elb-date">Date de naissance *</label>
			<input type="date" id="elb-date" name="date_naissance" required placeholder="jj/mm/aaaa">
		</div>
		<div class="form-field">
			<label for="elb-heure">Heure de naissance *</label>
			<input type="time" id="elb-heure" name="heure_naissance" required placeholder="jj/mm/aaaa">
			<p class="form-note">Confirmation de l'heure de naissance : état civil / carnet de santé / entourage</p>
		</div>
	</div>
	<div class="form-field">
		<label for="elb-commentaire">Commentaire</label>
		<textarea id="elb-commentaire" name="commentaire" rows="4" placeholder="Décrivez votre situation"></textarea>
	</div>
	<div class="form-submit">
		<button type="submit" class="submit-btn">Envoyer</button>
	</div>
</form>
