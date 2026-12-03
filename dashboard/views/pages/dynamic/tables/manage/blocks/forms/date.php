<?php if ($module->columns[$i]->type_column == "date"): ?>

	<div class="input-group">
		
		<input 
		type="text" 
		class="form-control rounded-start datepicker" 
		placeholder="DD-MM-YYYY"
		id="<?php echo $module->columns[$i]->title_column ?>"  
		name="<?php echo $module->columns[$i]->title_column ?>"
		value="<?php
			if (!empty($data[$module->columns[$i]->title_column])) {
				$fecha = urldecode($data[$module->columns[$i]->title_column]);
				$date = DateTime::createFromFormat('!Y-m-d', $fecha);

				echo ($date && $date->format('Y-m-d') === $fecha)
					? $date->format('d-m-Y')
					: htmlspecialchars($fecha, ENT_QUOTES, 'UTF-8');
			}
		?>"
		>

		<div class="input-group-text rounded-end">
			<i class="bi bi-calendar"></i>
		</div>

	</div>

<?php endif ?>