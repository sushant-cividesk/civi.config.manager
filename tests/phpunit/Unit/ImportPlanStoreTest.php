<?php

declare(strict_types=1);

namespace Civi\ConfigManager\Tests\Unit;

use Civi\ConfigManager\Service\ConfigScope;
use Civi\ConfigManager\Service\ImportPlanStore;
use Civi\ConfigManager\Service\ImportReviewPlanGuard;
use Civi\ConfigManager\Tests\Support\TemporaryDirectoryTrait;
use PHPUnit\Framework\TestCase;

final class ImportPlanStoreTest extends TestCase {
  use TemporaryDirectoryTrait;

  protected function tearDown(): void {
    $this->removeTemporaryDirectories();
    parent::tearDown();
  }

  public function testInheritedTraitEditInvalidatesImplementationFingerprint(): void {
    $root = $this->createTemporaryDirectory();
    $guard = new ImportReviewPlanGuard(new ImportPlanStore($root), new ConfigScope());
    $trait = $root . '/Logic.php';
    $name = 'PlanFixture' . bin2hex(random_bytes(6));
    file_put_contents($trait, "<?php trait {$name}Logic {}");
    file_put_contents($root . '/Handler.php', "<?php class {$name}Base { use {$name}Logic; } class $name extends {$name}Base {}");
    require $trait;
    require $root . '/Handler.php';
    $handlers = [new $name()];
    $before = $guard->implementationFingerprint($handlers);
    file_put_contents($trait, "\n// New implementation", FILE_APPEND);
    self::assertNotSame($before, $guard->implementationFingerprint($handlers));
    unlink($trait);
    $this->expectException(\RuntimeException::class);
    $this->expectExceptionMessage('Cannot verify the import implementation');
    $guard->implementationFingerprint($handlers);
  }

  public function testPlanRoundTripAndStableFingerprint(): void {
    $root = $this->createTemporaryDirectory();
    $store = new ImportPlanStore($root);

    self::assertSame(
      $store->fingerprint(['b' => 2, 'a' => ['y' => 2, 'x' => 1]]),
      $store->fingerprint(['a' => ['x' => 1, 'y' => 2], 'b' => 2])
    );

    $plan = $store->create(['operation' => 'import', 'requested_types' => ['custom-data']]);
    $loaded = $store->load((string) $plan['plan_id']);

    self::assertSame($plan, $loaded);
    self::assertMatchesRegularExpression('/^[a-f0-9]{48}$/', (string) $plan['plan_id']);
  }

  public function testTamperedPlanFailsClosed(): void {
    $root = $this->createTemporaryDirectory();
    $store = new ImportPlanStore($root);
    $plan = $store->create(['operation' => 'import', 'requested_types' => ['custom-data']]);
    $path = $root . '/' . $plan['plan_id'] . '.json';
    $data = json_decode((string) file_get_contents($path), TRUE);
    $data['requested_types'] = ['settings'];
    file_put_contents($path, json_encode($data));

    $this->expectException(\RuntimeException::class);
    $this->expectExceptionMessage('integrity check');
    $store->load((string) $plan['plan_id']);
  }

  public function testExpiredPlanFailsClosedAndIsRemoved(): void {
    $root = $this->createTemporaryDirectory();
    $store = new ImportPlanStore($root, 1);
    $plan = $store->create(['operation' => 'import']);
    sleep(2);

    try {
      $store->load((string) $plan['plan_id']);
      self::fail('Expired plan should have been rejected.');
    }
    catch (\RuntimeException $e) {
      self::assertStringContainsString('expired', $e->getMessage());
    }
    self::assertFileDoesNotExist($root . '/' . $plan['plan_id'] . '.json');
  }

}
