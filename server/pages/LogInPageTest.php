<?php

declare(strict_types=1);

namespace App\Pages;

use PHPUnit\Framework\TestCase;
use RapDv\Server\Request;

final class LogInPageTest extends TestCase {
  public function testRendersLogInFields(): void {
    $html = LogInPage::render(Request::create());
    $this->assertStringContainsString("No account needed. Just enter your email to get started.", $html);
    $this->assertStringContainsString("Continue with Google", $html);
  }
}
