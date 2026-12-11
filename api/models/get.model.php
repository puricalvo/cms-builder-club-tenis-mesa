<?php

require_once "connection.php";

class GetModel{

	/*=============================================
	Peticiones GET sin filtro
	=============================================*/

	static public function getData($table, $select,$orderBy,$orderMode,$startAt,$endAt){

		/*=============================================
		Validar existencia de la tabla y de las columnas
		=============================================*/

		$selectArray = explode(",",$select);

		if(empty(Connection::getColumnsData($table, $selectArray))){

			return null;

		}

		/*=============================================
		Sin ordenar y sin limitar datos
		=============================================*/

		$sql = "SELECT $select FROM $table";

		/*=============================================
		Ordenar datos sin limites
		=============================================*/

		if($orderBy != null && $orderMode != null && $startAt == null && $endAt == null){

			$sql = "SELECT $select FROM $table ORDER BY $orderBy $orderMode";

		}

		/*=============================================
		Ordenar y limitar datos
		=============================================*/

		if($orderBy != null && $orderMode != null && $startAt != null && $endAt != null){

			$sql = "SELECT $select FROM $table ORDER BY $orderBy $orderMode LIMIT $startAt, $endAt";

		}

		/*=============================================
		Limitar datos sin ordenar
		=============================================*/

		if($orderBy == null && $orderMode == null && $startAt != null && $endAt != null){

			$sql = "SELECT $select FROM $table LIMIT $startAt, $endAt";

		}

		$stmt = Connection::connect()->prepare($sql);

		try{

			$stmt -> execute();

		}catch(PDOException $Exception){

			return null;

		}

		return $stmt -> fetchAll(PDO::FETCH_CLASS);

	}

	/*=============================================
	Peticiones GET con filtro
	=============================================*/

	static public function getDataFilter($table, $select, $linkTo, $equalTo, $orderBy,$orderMode,$startAt,$endAt){

		/*=============================================
		Validar existencia de la tabla y de las columnas
		=============================================*/

		$linkToArray = explode(",",$linkTo);
		$selectArray = explode(",",$select);

		foreach ($linkToArray  as $key => $value) {
			array_push($selectArray, $value);
		}

		$selectArray = array_unique($selectArray);


		if(empty(Connection::getColumnsData($table,$selectArray ))){

			return null;

		}

		$equalToArray = explode(",",$equalTo);
		$linkToText = "";

		if(count($linkToArray)>1){

			foreach ($linkToArray as $key => $value) {

				if($key > 0){

					$linkToText .= "AND ".$value." = :".$value." ";
				}
			}

		}

		/*=============================================
		Sin ordenar y sin limitar datos
		=============================================*/

		$sql = "SELECT $select FROM $table WHERE $linkToArray[0] = :$linkToArray[0] $linkToText";

		/*=============================================
		Ordenar datos sin limites
		=============================================*/

		if($orderBy != null && $orderMode != null && $startAt == null && $endAt == null){

			$sql = "SELECT $select FROM $table WHERE $linkToArray[0] = :$linkToArray[0] $linkToText ORDER BY $orderBy $orderMode";

		}

		/*=============================================
		Ordenar y limitar datos
		=============================================*/

		if($orderBy != null && $orderMode != null && $startAt != null && $endAt != null){

			$sql = "SELECT $select FROM $table WHERE $linkToArray[0] = :$linkToArray[0] $linkToText ORDER BY $orderBy $orderMode LIMIT $startAt, $endAt";

		}

		/*=============================================
		Limitar datos sin ordenar
		=============================================*/

		if($orderBy == null && $orderMode == null && $startAt != null && $endAt != null){

			$sql = "SELECT $select FROM $table WHERE $linkToArray[0] = :$linkToArray[0] $linkToText LIMIT $startAt, $endAt";

		}

		$stmt = Connection::connect()->prepare($sql);

		foreach ($linkToArray as $key => $value) {

			$stmt -> bindParam(":".$value, $equalToArray[$key], PDO::PARAM_STR);

		}

		try{

			$stmt -> execute();

		}catch(PDOException $Exception){

			return null;

		}

		return $stmt -> fetchAll(PDO::FETCH_CLASS);

	}

	/*=============================================
	Peticiones GET sin filtro entre tablas relacionadas
	=============================================*/

	static public function getRelData($rel, $type, $select, $orderBy,$orderMode,$startAt,$endAt){

		/*=============================================
		Validar existencia de las columnas
		=============================================*/

		$relArray = explode(",", $rel);
		$typeArray = explode(",", $type);
		$innerJoinText = "";

		if(count($relArray)>1){

			foreach ($relArray as $key => $value) {

				/*=============================================
				Validar existencia de la tabla y de las columnas
				=============================================*/

				if(empty(Connection::getColumnsData($value,["*"]))){

					return null;

				}

				if($key > 0){

					$innerJoinText .= "INNER JOIN ".$value." ON ".$relArray[0].".id_".$typeArray[$key]."_".$typeArray[0] ." = ".$value.".id_".$typeArray[$key]." ";
				}
			}


			/*=============================================
			Sin ordenar y sin limitar datos
			=============================================*/

			$sql = "SELECT $select FROM $relArray[0] $innerJoinText";

			/*=============================================
			Ordenar datos sin limites
			=============================================*/

			if($orderBy != null && $orderMode != null && $startAt == null && $endAt == null){

				$sql = "SELECT $select FROM $relArray[0] $innerJoinText ORDER BY $orderBy $orderMode";

			}

			/*=============================================
			Ordenar y limitar datos
			=============================================*/

			if($orderBy != null && $orderMode != null && $startAt != null && $endAt != null){

				$sql = "SELECT $select FROM $relArray[0] $innerJoinText ORDER BY $orderBy $orderMode LIMIT $startAt, $endAt";

			}

			/*=============================================
			Limitar datos sin ordenar
			=============================================*/

			if($orderBy == null && $orderMode == null && $startAt != null && $endAt != null){

				$sql = "SELECT $select FROM $relArray[0] $innerJoinText LIMIT $startAt, $endAt";

			}

			$stmt = Connection::connect()->prepare($sql);

			try{

				$stmt -> execute();

			}catch(PDOException $Exception){

				return null;

			}

			return $stmt -> fetchAll(PDO::FETCH_CLASS);

		}else{

			return null;
		}

	}

	/*=============================================
	Peticiones GET con filtro entre tablas relacionadas
	=============================================*/

	static public function getRelDataFilter($rel, $type, $select, $linkTo, $equalTo, $orderBy,$orderMode,$startAt,$endAt){


		/*=============================================
		Organizamos los filtros
		=============================================*/

		$linkToArray = explode(",",$linkTo);
		$equalToArray = explode(",",$equalTo);
		$linkToText = "";

		if(count($linkToArray)>1){

			foreach ($linkToArray as $key => $value) {

				if($key > 0){

					$linkToText .= "AND ".$value." = :".$value." ";
				}
			}

		}

		/*=============================================
		Organizamos las relaciones
		=============================================*/

		$relArray = explode(",", $rel);
		$typeArray = explode(",", $type);
		$innerJoinText = "";

		if(count($relArray)>1){

			foreach ($relArray as $key => $value) {

				/*=============================================
				Validar existencia de la tabla
				=============================================*/

				if(empty(Connection::getColumnsData($value, ["*"]))){

					return null;

				}

				if($key > 0){

					$innerJoinText .= "INNER JOIN ".$value." ON ".$relArray[0].".id_".$typeArray[$key]."_".$typeArray[0] ." = ".$value.".id_".$typeArray[$key]." ";
				}
			}


			/*=============================================
			Sin ordenar y sin limitar datos
			=============================================*/

			$sql = "SELECT $select FROM $relArray[0] $innerJoinText WHERE $linkToArray[0] = :$linkToArray[0] $linkToText";

			/*=============================================
			Ordenar datos sin limites
			=============================================*/

			if($orderBy != null && $orderMode != null && $startAt == null && $endAt == null){

				$sql = "SELECT $select FROM $relArray[0] $innerJoinText WHERE $linkToArray[0] = :$linkToArray[0] $linkToText ORDER BY $orderBy $orderMode";

			}

			/*=============================================
			Ordenar y limitar datos
			=============================================*/

			if($orderBy != null && $orderMode != null && $startAt != null && $endAt != null){

				$sql = "SELECT $select FROM $relArray[0] $innerJoinText WHERE $linkToArray[0] = :$linkToArray[0] $linkToText ORDER BY $orderBy $orderMode LIMIT $startAt, $endAt";

			}

			/*=============================================
			Limitar datos sin ordenar
			=============================================*/

			if($orderBy == null && $orderMode == null && $startAt != null && $endAt != null){

				$sql = "SELECT $select FROM $relArray[0] $innerJoinText WHERE $linkToArray[0] = :$linkToArray[0] $linkToText LIMIT $startAt, $endAt";

			}

			$stmt = Connection::connect()->prepare($sql);

			foreach ($linkToArray as $key => $value) {

				$stmt -> bindParam(":".$value, $equalToArray[$key], PDO::PARAM_STR);

			}

			try{

				$stmt -> execute();

			}catch(PDOException $Exception){

				return null;

			}

			return $stmt -> fetchAll(PDO::FETCH_CLASS);

		}else{

			return null;
		}

	}

	/*=============================================
	Peticiones GET para el buscador sin relaciones
	=============================================*/

	static public function getDataSearch($table, $select, $linkTo, $search,$orderBy,$orderMode,$startAt,$endAt,$columnFilter = null,$columnFilterValue = null,$dateFilterColumn = null,$dateFilterStart = null,$dateFilterEnd = null){

	/*=============================================
	Validar existencia de la tabla y de las columnas
	=============================================*/

		$linkToArray = explode(",",$linkTo);
		$selectArray = explode(",",$select);

		foreach ($linkToArray  as $key => $value) {
			array_push($selectArray, $value);
		}

		/*=============================================
		Validar parámetros del filtro por columna
		=============================================*/

		if($columnFilter !== null || $columnFilterValue !== null){

			if(!is_string($columnFilter) ||
			!preg_match('/^[a-zA-Z0-9_]+$/D', $columnFilter) ||
			!is_string($columnFilterValue) ||
			$columnFilterValue === ""){

				return null;

			}

			array_push($selectArray, $columnFilter);

		}

		/*=============================================
		Validar parámetros del filtro de fechas
		=============================================*/

		if($dateFilterColumn !== null || $dateFilterStart !== null || $dateFilterEnd !== null){

			if(!is_string($dateFilterColumn) ||
			!preg_match('/^[a-zA-Z0-9_]+$/D', $dateFilterColumn) ||
			!is_string($dateFilterStart) ||
			!is_string($dateFilterEnd) ||
			!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $dateFilterStart) ||
			!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $dateFilterEnd)){

				return null;

			}

			if(!checkdate((int)substr($dateFilterStart,5,2),(int)substr($dateFilterStart,8,2),(int)substr($dateFilterStart,0,4)) ||
			!checkdate((int)substr($dateFilterEnd,5,2),(int)substr($dateFilterEnd,8,2),(int)substr($dateFilterEnd,0,4)) ||
			$dateFilterStart > $dateFilterEnd){

				return null;

			}

			array_push($selectArray, $dateFilterColumn);

		}

		$selectArray = array_unique($selectArray);

		if(empty(Connection::getColumnsData($table,$selectArray ))){

			return null;

		}

		$searchArray = explode(",",$search);
		$linkToText = "";

		/*=============================================
		Preparar parámetro del término de búsqueda
		=============================================*/

		$searchParam = "searchTermValue";

		while(in_array($searchParam, $linkToArray, true)){

			$searchParam .= "_";

		}

		$searchValue = "%".$searchArray[0]."%";

		/*=============================================
		Preparar filtro por columna configurada
		=============================================*/

		$columnFilterText = "";
		$columnFilterParam = "configuredFilterValue";

		if($columnFilter !== null && $columnFilterValue !== null){

			while(in_array($columnFilterParam, $linkToArray, true)){

				$columnFilterParam .= "_";

			}

			$columnFilterText = "AND `$columnFilter` = :".$columnFilterParam;

		}

		/*=============================================
		Preparar filtro por rango de fechas
		=============================================*/

		$dateFilterText = "";
		$dateStartParam = "dateFilterStartValue";
		$dateEndParam = "dateFilterEndValue";

		if($dateFilterColumn !== null && $dateFilterStart !== null && $dateFilterEnd !== null){

			while(in_array($dateStartParam, $linkToArray, true)){

				$dateStartParam .= "_";

			}

			while(in_array($dateEndParam, $linkToArray, true)){

				$dateEndParam .= "_";

			}

			$dateFilterText = "AND `$dateFilterColumn` BETWEEN :".$dateStartParam." AND :".$dateEndParam;

		}

		if(count($linkToArray)>1){

			foreach ($linkToArray as $key => $value) {

				if($key > 0){

					$linkToText .= "AND ".$value." = :".$value." ";
				}
			}

		}


		/*=============================================
		Sin ordenar y sin limitar datos
		=============================================*/

		$sql = "SELECT $select FROM $table WHERE $linkToArray[0] LIKE :$searchParam $linkToText $columnFilterText $dateFilterText";

		/*=============================================
		Ordenar datos sin limites
		=============================================*/

		if($orderBy != null && $orderMode != null && $startAt == null && $endAt == null){

			$sql = "SELECT $select FROM $table WHERE $linkToArray[0] LIKE :$searchParam $linkToText $columnFilterText $dateFilterText ORDER BY $orderBy $orderMode";
		}

		/*=============================================
		Ordenar y limitar datos
		=============================================*/

		if($orderBy != null && $orderMode != null && $startAt != null && $endAt != null){

			$sql = "SELECT $select FROM $table WHERE $linkToArray[0] LIKE :$searchParam $linkToText $columnFilterText $dateFilterText ORDER BY $orderBy $orderMode LIMIT $startAt, $endAt";
		}
		/*=============================================
		Limitar datos sin ordenar
		=============================================*/

		if($orderBy == null && $orderMode == null && $startAt != null && $endAt != null){

			$sql = "SELECT $select FROM $table WHERE $linkToArray[0] LIKE :$searchParam $linkToText $columnFilterText $dateFilterText LIMIT $startAt, $endAt";

		}

		$stmt = Connection::connect()->prepare($sql);

		/*=============================================
		Vincular término de búsqueda
		=============================================*/

		$stmt -> bindValue(":".$searchParam, $searchValue, PDO::PARAM_STR);

		foreach ($linkToArray as $key => $value) {

			if($key > 0){

				$stmt -> bindParam(":".$value, $searchArray[$key], PDO::PARAM_STR);

			}

		}

		/*=============================================
		Vincular valor del filtro por columna
		=============================================*/

		if($columnFilterText !== ""){

			$stmt -> bindValue(":".$columnFilterParam, $columnFilterValue, PDO::PARAM_STR);

		}

		/*=============================================
		Vincular valores del filtro de fechas
		=============================================*/

		if($dateFilterText !== ""){

			$stmt -> bindValue(":".$dateStartParam, $dateFilterStart, PDO::PARAM_STR);
			$stmt -> bindValue(":".$dateEndParam, $dateFilterEnd, PDO::PARAM_STR);

		}

		try{

			$stmt -> execute();

		}catch(PDOException $Exception){

			return null;

		}

		return $stmt -> fetchAll(PDO::FETCH_CLASS);


	}


	/*=============================================
	Peticiones GET para el buscador entre tablas relacionadas
	=============================================*/

	static public function getRelDataSearch($rel, $type, $select, $linkTo, $search, $orderBy,$orderMode,$startAt,$endAt){


		/*=============================================
		Organizamos los filtros
		=============================================*/
		$linkToArray = explode(",",$linkTo);
		$searchArray = explode(",",$search);
		$linkToText = "";

		if(count($linkToArray)>1){

			foreach ($linkToArray as $key => $value) {

				if($key > 0){

					$linkToText .= "AND ".$value." = :".$value." ";
				}
			}

		}

		/*=============================================
		Organizamos las relaciones
		=============================================*/

		$relArray = explode(",", $rel);
		$typeArray = explode(",", $type);
		$innerJoinText = "";

		if(count($relArray)>1){

			foreach ($relArray as $key => $value) {

				/*=============================================
				Validar existencia de la tabla
				=============================================*/

				if(empty(Connection::getColumnsData($value, ["*"]))){

					return null;

				}

				if($key > 0){

					$innerJoinText .= "INNER JOIN ".$value." ON ".$relArray[0].".id_".$typeArray[$key]."_".$typeArray[0] ." = ".$value.".id_".$typeArray[$key]." ";
				}
			}


			/*=============================================
			Sin ordenar y sin limitar datos
			=============================================*/

			$sql = "SELECT $select FROM $relArray[0] $innerJoinText WHERE $linkToArray[0] LIKE '%$searchArray[0]%' $linkToText";

			/*=============================================
			Ordenar datos sin limites
			=============================================*/

			if($orderBy != null && $orderMode != null && $startAt == null && $endAt == null){

				$sql = "SELECT $select FROM $relArray[0] $innerJoinText WHERE $linkToArray[0] LIKE '%$searchArray[0]%' $linkToText ORDER BY $orderBy $orderMode";

			}

			/*=============================================
			Ordenar y limitar datos
			=============================================*/

			if($orderBy != null && $orderMode != null && $startAt != null && $endAt != null){

				$sql = "SELECT $select FROM $relArray[0] $innerJoinText WHERE $linkToArray[0] LIKE '%$searchArray[0]%' $linkToText ORDER BY $orderBy $orderMode LIMIT $startAt, $endAt";

			}

			/*=============================================
			Limitar datos sin ordenar
			=============================================*/

			if($orderBy == null && $orderMode == null && $startAt != null && $endAt != null){

				$sql = "SELECT $select FROM $relArray[0] $innerJoinText WHERE $linkToArray[0] LIKE '%$searchArray[0]%' $linkToText LIMIT $startAt, $endAt";

			}

			$stmt = Connection::connect()->prepare($sql);

			foreach ($linkToArray as $key => $value) {

				if($key > 0){

					$stmt -> bindParam(":".$value, $searchArray[$key], PDO::PARAM_STR);

				}

			}

			try{

				$stmt -> execute();

			}catch(PDOException $Exception){

				return null;

			}

			return $stmt -> fetchAll(PDO::FETCH_CLASS);

		}else{

			return null;
		}

	}

	/*=============================================
	Peticiones GET para selección de rangos
	=============================================*/

	static public function getDataRange($table,$select,$linkTo,$between1,$between2,$orderBy,$orderMode,$startAt,$endAt, $filterTo, $inTo,$columnFilter = null,$columnFilterValue = null){

		/*=============================================
		Validar existencia de la tabla y de las columnas
		=============================================*/

		$linkToArray = explode(",",$linkTo);

		if($filterTo != null){
			$filterToArray = explode(",",$filterTo);
		}else{
			$filterToArray =array();
		}

		$selectArray = explode(",",$select);

		foreach ($linkToArray  as $key => $value) {
			array_push($selectArray, $value);
		}

		foreach ($filterToArray  as $key => $value) {
			array_push($selectArray, $value);
		}

		/*=============================================
		Validar parámetros del filtro por columna
		=============================================*/

		if($columnFilter !== null || $columnFilterValue !== null){

			if(!is_string($columnFilter) ||
			!preg_match('/^[a-zA-Z0-9_]+$/D', $columnFilter) ||
			!is_string($columnFilterValue) ||
			$columnFilterValue === ""){

				return null;

			}

			array_push($selectArray, $columnFilter);

		}

		$selectArray = array_unique($selectArray);

		if(empty(Connection::getColumnsData($table,$selectArray ))){

			return null;

		}

		$filter = "";

		if($filterTo != null && $inTo != null){

			$filter = 'AND '.$filterTo.' IN ('.$inTo.')';

		}

		/*=============================================
		Preparar filtro por columna configurada
		=============================================*/

		$columnFilterText = "";

		if($columnFilter !== null && $columnFilterValue !== null){

			$columnFilterText = "AND `$columnFilter` = :configuredFilterValue";

		}

		/*=============================================
		Sin ordenar y sin limitar datos
		=============================================*/

		$sql = "SELECT $select FROM $table WHERE $linkTo BETWEEN :rangeStartValue AND :rangeEndValue $filter $columnFilterText";

		/*=============================================
		Ordenar datos sin limites
		=============================================*/

		if($orderBy != null && $orderMode != null && $startAt == null && $endAt == null){

			$sql = "SELECT $select FROM $table WHERE $linkTo BETWEEN :rangeStartValue AND :rangeEndValue $filter $columnFilterText ORDER BY $orderBy $orderMode";

		}

		/*=============================================
		Ordenar y limitar datos
		=============================================*/

		if($orderBy != null && $orderMode != null && $startAt != null && $endAt != null){

			$sql = "SELECT $select FROM $table WHERE $linkTo BETWEEN :rangeStartValue AND :rangeEndValue $filter $columnFilterText ORDER BY $orderBy $orderMode LIMIT :startAt, :endAt";

		}

		/*=============================================
		Limitar datos sin ordenar
		=============================================*/

		if($orderBy == null && $orderMode == null && $startAt != null && $endAt != null){

			$sql = "SELECT $select FROM $table WHERE $linkTo BETWEEN :rangeStartValue AND :rangeEndValue $filter $columnFilterText LIMIT :startAt, :endAt";

		}

		$stmt = Connection::connect()->prepare($sql);

		/*=============================================
		Vincular valores del rango de fechas
		=============================================*/

		$stmt -> bindValue(":rangeStartValue", $between1, PDO::PARAM_STR);
		$stmt -> bindValue(":rangeEndValue", $between2, PDO::PARAM_STR);

		/*=============================================
		Vincular valores de paginación
		=============================================*/

		if($startAt !== null && $endAt !== null){

			$stmt -> bindValue(":startAt", (int)$startAt, PDO::PARAM_INT);
			$stmt -> bindValue(":endAt", (int)$endAt, PDO::PARAM_INT);

		}

		/*=============================================
		Vincular valor del filtro por columna
		=============================================*/

		if($columnFilterText !== ""){

			$stmt -> bindValue(":configuredFilterValue", $columnFilterValue, PDO::PARAM_STR);

		}

		try{

			$stmt -> execute();

		}catch(PDOException $Exception){

			return null;

		}

		return $stmt -> fetchAll(PDO::FETCH_CLASS);

	}

	/*=============================================
	Peticiones GET para selección de rangos con relaciones
	=============================================*/

	static public function getRelDataRange($rel,$type,$select,$linkTo,$between1,$between2,$orderBy,$orderMode,$startAt,$endAt, $filterTo, $inTo){

		/*=============================================
		Validar existencia de la tabla y de las columnas
		=============================================*/

		$linkToArray = explode(",",$linkTo);

		if($filterTo != null){
			$filterToArray = explode(",",$filterTo);
		}else{
			$filterToArray =array();
		}

		$filter = "";

		if($filterTo != null && $inTo != null){

			$filter = 'AND '.$filterTo.' IN ('.$inTo.')';

		}

		$relArray = explode(",", $rel);
		$typeArray = explode(",", $type);
		$innerJoinText = "";

		if(count($relArray)>1){

			foreach ($relArray as $key => $value) {

				/*=============================================
				Validar existencia de la tabla
				=============================================*/

				if(empty(Connection::getColumnsData($value, ["*"]))){

					return null;

				}


				if($key > 0){

					$innerJoinText .= "INNER JOIN ".$value." ON ".$relArray[0].".id_".$typeArray[$key]."_".$typeArray[0]." = ".$value.".id_".$typeArray[$key]." ";
				}
			}

			/*=============================================
			Sin ordenar y sin limitar datos
			=============================================*/

			$sql = "SELECT $select FROM $relArray[0] $innerJoinText WHERE $linkTo BETWEEN '$between1' AND '$between2' $filter";

			/*=============================================
			Ordenar datos sin limites
			=============================================*/

			if($orderBy != null && $orderMode != null && $startAt == null && $endAt == null){

				$sql = "SELECT $select FROM $relArray[0] $innerJoinText WHERE $linkTo BETWEEN '$between1' AND '$between2' $filter ORDER BY $orderBy $orderMode";

			}

			/*=============================================
			Ordenar y limitar datos
			=============================================*/

			if($orderBy != null && $orderMode != null && $startAt != null && $endAt != null){

				$sql = "SELECT $select FROM $relArray[0] $innerJoinText WHERE $linkTo BETWEEN '$between1' AND '$between2' $filter ORDER BY $orderBy $orderMode LIMIT $startAt, $endAt";

			}

			/*=============================================
			Limitar datos sin ordenar
			=============================================*/

			if($orderBy == null && $orderMode == null && $startAt != null && $endAt != null){

				$sql = "SELECT $select FROM $relArray[0] $innerJoinText WHERE $linkTo BETWEEN '$between1' AND '$between2' $filter LIMIT $startAt, $endAt";

			}

			$stmt = Connection::connect()->prepare($sql);

			try{

				$stmt -> execute();

			}catch(PDOException $Exception){

				return null;

			}

			return $stmt -> fetchAll(PDO::FETCH_CLASS);

		}else{

			return null;
		}

	}


}

