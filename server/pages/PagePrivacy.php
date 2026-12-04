<?php

declare(strict_types=1);

namespace App\Pages;

use RapDv\View\View;

class PagePrivacy {
  public static function render(): string {
    return View::render("pages/Privacy");
  }
}
