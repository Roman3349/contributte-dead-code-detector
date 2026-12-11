<?php declare(strict_types = 1);

namespace Tests\Fixtures\FormsWizard;

use Contributte\FormWizard\Wizard;
use Nette\Forms\Form;

abstract class BaseWizard extends Wizard
{

	protected function createStep1(): Form
	{
		return $this->createForm();
	}

}

class OrderWizard extends BaseWizard
{

	protected function createStep2(): Form
	{
		return $this->createForm();
	}

	protected function createStep10(): Form
	{
		return $this->createForm();
	}

	protected function createStep0(): Form // error: Unused Tests\Fixtures\FormsWizard\OrderWizard::createStep0
	{
		return $this->createForm();
	}

	protected function createstep3(): Form // error: Unused Tests\Fixtures\FormsWizard\OrderWizard::createstep3
	{
		return $this->createForm();
	}

	protected function createStepSummary(): Form // error: Unused Tests\Fixtures\FormsWizard\OrderWizard::createStepSummary
	{
		return $this->createForm();
	}

}

class NotWizard
{

	public function createStep1(): void // error: Unused Tests\Fixtures\FormsWizard\NotWizard::createStep1
	{
	}

}
