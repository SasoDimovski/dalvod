<?php

namespace Modules\Towers\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TowersUpdateRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {

        return [
            'id_tower_type' => 'required',
            'voltage' => 'required',
            'name' => 'required',
            'specification' => 'required',
//            'ag' => 'required',
//            'mass' => 'required',
//            'vid' => 'required',
//            'vis' => 'required',
//            'vig' => 'required',
//            'mhr' => 'required',
//            'dkp' => 'required',
//            'dkz' => 'required',
//            'rap' => 'required',
//            'raz' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'id_tower_type.required' => __('global.required', ['name' => __('towers.id_tower_type')]),
            'voltage.required' => __('global.required', ['name' => __('towers.voltage')]),
            'name.required' => __('global.required', ['name' => __('towers.name')]),
            'specification.required' => __('global.required', ['name' => __('towers.specification')]),
//            'ag.required' => __('global.required', ['name' => __('towers.ag')]),
//            'mass.required' => __('global.required', ['name' => __('towers.mass')]),
//            'vid.required' => __('global.required', ['name' => __('towers.vid')]),
//            'vis.required' => __('global.required', ['name' => __('towers.vis')]),
//            'vig.required' => __('global.required', ['name' => __('towers.vig')]),
//            'mhr.required' => __('global.required', ['name' => __('towers.mhr')]),
//            'dkp.required' => __('global.required', ['name' => __('towers.dkp')]),
//            'dkz.required' => __('global.required', ['name' => __('towers.dkz')]),
//            'rap.required' => __('global.required', ['name' => __('towers.rap')]),
//            'raz.required' => __('global.required', ['name' => __('towers.raz')]),
        ];
    }

}
