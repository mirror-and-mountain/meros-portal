<?php

namespace MM\Meros\Portal\App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Renderless;
use Illuminate\Support\Facades\Auth;

use MM\Meros\Portal\Accessor;
use MM\Meros\Facades\Components\Forms;

use MM\Meros\App\Components\Fields\Repeater;
use MM\Meros\App\Livewire\Concerns\InteractsWithForms;

use MM\Meros\Contracts\Features\Components\Form;
use MM\Meros\Contracts\Features\Components\Field;

class PortalLogin extends Component {
    use InteractsWithForms;

    private string $formHtml = '';

    public function mount() {
        $this->formHtml = $this->makeMerosForm('meros-portal-login')->html();
    }

    protected function makeMerosForm(string $formId): Form {
        return Forms::checkout(Accessor::get())
        ->make(function (Form $form) {
            $form->id('meros-portal-login');
            $form->name('meros_portal_login');
            $form->submitText('Login');
            $form->useDefaultStyles();
            $form->repeaterEditFormLoader('livewireRepeaterEditForm');

            $form->field('text', [
                'id'       => 'meros-portal-login-username',
                'name'     => 'username',
                'label'    => 'Username',
                'required' => true
            ], false);

            $form->field('password', [
                'id'       => 'meros-portal-login-password',
                'name'     => 'password',
                'label'    => 'Password',
                'required' => true
            ], false);

            $form->field('repeater', function (Repeater $repeater) {
                $repeater->id('meros-portal-login-repeater');
                $repeater->name('repeater');
                $repeater->description('Configure the repeater fields.');

                $repeater->field('text', [
                    'id'       => 'meros-portal-login-repeater-field',
                    'name'     => 'repeater_field',
                    'label'    => 'Repeater Field',
                    'required' => true
                ]);

                $repeater->editForm(function (Form $form) {
                    $form->useDefaultStyles();
                    $form->field('text', [
                        'id'       => 'meros-portal-login-repeater-edit-field',
                        'name'     => 'repeater_edit_field',
                        'label'    => 'Repeater Edit Field',
                        'required' => true
                    ], false);
                    return $form;
                });
            }, false);

            $form->onSubmit('merosPortalLogin');
        });
    }

    public function render() {
        return view('meros_portal::portal-login', [
            'formHtml' => $this->formHtml
        ])->layout('meros_portal::portal-layout');
    }

    #[Renderless]
    public function login(string $username, string $password): bool {
        if ($username !== '' && $password !== '') {
            $result = Auth::attempt([
                'email' => $username,
                'password' => $password
            ]);

            if ($result === true) {
                $this->redirectRoute('portal.dashboard');
            }

            return $result;
        }

        return false;
    }
}