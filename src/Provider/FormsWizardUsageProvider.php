<?php declare(strict_types = 1);

namespace Contributte\DeadCodeDetector\Provider;

use Composer\InstalledVersions;
use Contributte\FormWizard\Wizard;
use ReflectionMethod;
use ShipMonk\PHPStan\DeadCode\Provider\ActivatableUsageProvider;
use ShipMonk\PHPStan\DeadCode\Provider\ReflectionBasedMemberUsageProvider;
use ShipMonk\PHPStan\DeadCode\Provider\VirtualUsageData;
use function preg_match;

/**
 * @see https://github.com/contributte/forms-wizard
 */
final class FormsWizardUsageProvider extends ReflectionBasedMemberUsageProvider implements ActivatableUsageProvider
{

	private readonly bool $enabled;

	public function __construct(?bool $enabled)
	{
		$this->enabled = $enabled ?? InstalledVersions::isInstalled('contributte/forms-wizard');
	}

	public function isEnabled(): bool
	{
		return $this->enabled;
	}

	/**
	 * Wizard::createComponent() creates the stepN component by calling createStepN(),
	 * the name is matched case-sensitively and steps are numbered from 1.
	 */
	protected function shouldMarkMethodAsUsed(ReflectionMethod $method): ?VirtualUsageData
	{
		if (
			preg_match('#^createStep[1-9]\d*$#', $method->getName()) === 1
			&& $method->getDeclaringClass()->isSubclassOf(Wizard::class)
		) {
			return VirtualUsageData::withNote('Wizard step factory called by contributte/forms-wizard');
		}

		return null;
	}

}
