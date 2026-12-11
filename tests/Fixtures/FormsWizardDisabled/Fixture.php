<?php declare(strict_types = 1);

namespace Tests\Fixtures\FormsWizardDisabled;

use Contributte\FormWizard\Wizard;
use Nette\Forms\Form;

class OrderWizard extends Wizard
{

	protected function createStep1(): Form // error: Unused Tests\Fixtures\FormsWizardDisabled\OrderWizard::createStep1
	{
		return $this->createForm();
	}

}
