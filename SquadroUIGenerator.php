<?php

class SquadroUIGenerator
{
    public static function entete(string $title): string
    {
        $entete = "<!DOCTYPE html>
<html lang=\"fr\">
  <head>
    <meta charset=\"utf-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
    <title>$title</title>
    <link rel=\"stylesheet\" href=\"https://cdn.jsdelivr.net/npm/bulma@1.0.2/css/bulma.min.css\">
  </head>
  <body>
  <section class=\"section\">
    <div class=\"hero\">
        <p> $title </p>
    </div>
  </section>
    ";
        return $entete;
    }

    public static function pied(): string
    {
        $pied = "</body>
</html>";
        return $pied;
    }

}