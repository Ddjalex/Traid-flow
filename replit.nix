{ pkgs }: {
	deps = [
   pkgs.php84Extensions.pdo_pgsql
   pkgs.php82Extensions.pdo_pgsql
		pkgs.php82
	];
}