@extends('admin/master')
@section('content')
    <?php
    $id_module = $module->id ?? '';
    $lang = request()->segment(2);
    $query = request()->getQueryString();

    $listing = app('request')->input('listing', config('projects.pagination'));

    $id = $project->id ?? '';
    $title = $project->title ?? old('title');
    $id_voltage = $project->id_voltage ?? old('id_voltage');
    $id_conductor = $project->id_conductor ?? old('id_conductor');
    $id_ground_wires = $project->id_ground_wires ?? old('id_ground_wires');
    $id_starting_point = $project->id_starting_point ?? old('id_starting_point');
    $id_ending_point = $project->id_ending_point ?? old('id_ending_point');
    $tensile_stress_cond = $project->tensile_stress_cond ?? old('tensile_stress_cond');
    $tensile_stress_ground = $project->tensile_stress_ground ?? old('tensile_stress_ground');
    $kn = $project->kn ?? old('kn');
    $ki = $project->ki ?? old('ki');
    $id_wind_pressure = $project->id_wind_pressure ?? old('id_wind_pressure');
    $id_insulator_chain = $project->id_insulator_chain ?? old('id_insulator_chain');
    $approx_field_length = $project->approx_field_length ?? old('approx_field_length');
    $approx_number_towers = $project->approx_number_towers ?? old('approx_number_towers');
    $num_cond_systems = $project->num_cond_systems ?? old('num_cond_systems');
    $num_cond_bundle = $project->num_cond_bundle ?? old('num_cond_bundle');
    $num_ground_wires = $project->num_ground_wires ?? old('num_ground_wires');


    $created_at = (isset($project->created_at)) ? date("d.m.Y H:i:s", strtotime($project->created_at)) : old('created_at');
    $updated_at = (isset($project->updated_at)) ? date("d.m.Y H:i:s", strtotime($project->updated_at)) : old('updated_at');


    $created_by = $project->created_by ?? old('created_by');
    $updated_by = $project->updated_by ?? old('updated_by');

    $active = $project->active ?? '';

    $id_point = $point->id ?? '';
    $title = $project->title ?? old('title');


    $id_point = $point->id ?? old('id_point');
    $stac_t_point = $point->stac_t ?? old('stac_t');
    $kota_t_point = $point->kota_t ?? old('kota_t');
    $agol_tr_point = $point->agol_tr ?? old('agol_tr');
    $id_tower_point = $point->id_tower ?? old('id_tower');
    $tower_tip_point = $point->tower->tip ?? old('id_tower_');
    $id_insulator1_point = $point->id_insulator1 ?? old('insulator1');
    $insulator1_tip_point = $point->insulator1->type ?? old('insulator1_');
    $id_insulator2_point = $point->id_insulator2 ?? old('insulator2');
    $insulator2_tip_point = $point->insulator2->type ?? old('insulator2_');

    $nap_pro_point = $point->nap_pro?? old('nap_pro');
    $nap_zaj_point = $point->nap_zaj?? old('nap_zaj');
    $nap_zaj2_point = $point->nap_zaj2 ?? old('nap_zaj2');
    $kndt_point = $point->kndt?? old('kndt');
    $kidt_point = $point->kidt?? old('kidt');
    $priv_point = $point->priv?? old('priv');




    $url = url('admin/' . $lang . '/' . $module->link);

    $url_store_points = $url . '/store-point/' . $id;
    $url_update_points = $url . '/update-point/' . $id.'/'.$id_point;
    $url_action_points = !empty($id_point) ? $url_update_points : $url_store_points;

    $url_delete_points = $url . '/delete_points';
    $url_delete_imported_points = $url . '/delete_imported_points';
    $url_return_points = $url . '/edit_points/' . $id;
    $url_import_points = $url . '/import_points/' . $id;

    $url_edit_point = $url . '/edit_point/' . $id;;

    $url_calculate = $url . '/calculate/' . $id;;

    $url_edit_towers = $url . '/towers';
    $url_edit_insulators = $url . '/insulators';



    $url_show_tower = $url . '/show-tower';

    $url_edit = $url . '/edit';
    $url_edit_endpoints = $url . '/edit_endpoints';
    $url_edit_points = $url . '/edit_points';

    /*======================================================================================*/
    $url_show_raspres = $url . '/show_raspres';
    $url_show_zatpol = $url . '/show_zatpol';
    $url_show_gapres = $url . '/show_gapres';
    $url_all_tables = $url . '/calculations';
    $url_controls = $url . '/controls';
    $url_situation = $url . '/situation';
    $url_show_table_forces = $url . '/show_table_forces';
    $url_show_table_towers = $url . '/show_table_towers';
    $url_show_table_stringing = $url . '/show_table_stringing';
    /*======================================================================================*/

    $path_upload = 'uploads/projects/';

    $message_error = (isset($id)) ? __('global.update_error') : __('global.save_error');
    $message_success = (isset($id)) ? __('global.update_success') : __('global.save_success');

    ?>


        <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">

        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">

                <div class="row mb-2">

                    <div class="col-sm-6">
                        <h1><i class="fa {{$module->design->icon}}"></i> {{$module->title }} </h1>
                    </div>

                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a
                                    href="{{$url}}">{{$module->title }}</a>
                            </li>
                        </ol>
                    </div>

                </div>


            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- / Content Header (Page header) -->

        <section class="content">
            <div class="container-fluid">

                @include('admin._flash-message')
                @if (count($errors) > 0)
                    <div id="toast-container" class="toast-top-full-width" onclick="closeErrorWindow(this)"
                         style="width:100%" >

                        <div class="toast toast-error" aria-live="assertive" style="width:100%" >
                            <div class="toast-progress" style="width:100%;"></div>
                            <button type="button" class="close" data-dismiss="toast-top-full-width"
                                    role="button" onclick="closeErrorWindow(this)">×
                            </button>
                            <p><strong>{{__('global.error_not')}}</strong></p>
                            <div class="toast-message">
                                @foreach ($errors->all() as $error)
                                    <div class="callout callout-danger"
                                         style="color: #0a0a0a!important;padding: 5px!important;">
                                        {!! $error !!}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif



                <div class="row">
                    @if($id)
                        @include('Projects::projects.edit-submenu')
                    @endif
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xll-12">

                        {{--=========================================================--}}
                        <div class="card card">

                            <div class="card-header">
                                <div class="row">
                                    <div class="col-sm-7 col-md-6  col-lg-5 col-xl-4">

                                    @if($active==0)
                                        &nbsp;<i class="fas fa-lock text-danger"
                                                 title="{{__('global.deactivated')}}"></i>
                                    @endif
                                    <h3 class="card-title">  @if(isset($id)&&!empty($id))
                                            <b>{{$title}}</b>, id: {{$id}}
                                        @else
                                            {{__('global.new_record')}}
                                        @endif</h3>&nbsp;&nbsp;
                                    </div>


                                        <div class="col-sm-7 col-md-6 col-lg-5 col-xl-4">
                                            <form id="form_calculations" method="GET" action="{{$url_calculate}}">
                                                @csrf

                                                <input type="hidden" name="id" value="{{$id}}">
                                                <input type="hidden" name="url_return" value="{{$url_controls. '/' . $id}}">
                                                <input type="hidden" name="message_error" value="{{ $message_error }}">
                                                <input type="hidden" name="message_success" value="{{ $message_success }}">
                                                <input type="hidden" name="query" value="{{ $query ?? '' }}">

                                                <button type="submit"
                                                        class="btn btn-sm {{ (int)$isCalculate === 1 ? 'btn-success' : 'btn-danger' }}">
                                                    пресметај
                                                </button>
                                            </form>
                                        </div>

                                </div>
                            </div>
                            <!-- /.card-header -->

                            <div class="card-body scrollmenu">
                                <div class="row">
                                    {{--=========================================================--}}


                                    <div class="col-sm-8">

                                        {{--=========================================================--}}
                                            <button class="btn btn-success">  <b>{{ __('projects.show-controls.kongras') }}</b></button>
                                            <div class="card card-danger mb-3">
                                                <div class="card-body">


                                                    @if(($kongras['count'] ?? 0) > 0)



                                                    <div class="row">
                                                        <span style="color: #a71d2a">{{__('projects.show-controls.kongras_no')}}</span>
                                                    </div>

                                                    <div class="row scrollmenu">

                                                        <table class="table_grid">

                                                            <thead>
                                                            <tr>
                                                                <th class="text-center">{{__('projects.show-controls.raspon')}}</th>

                                                                <th class="text-center" title="{{__('projects.show-controls.tower_name_start_des')}}">{{__('projects.show-controls.tower_name_start')}}</th>
                                                                <th class="text-center"  title="{{__('projects.show-controls.stac_start')}}">{{__('projects.show-controls.stac')}}</th>
                                                                <th class="text-center"   title="{{__('projects.show-controls.id_trasa_start')}}">{{__('projects.show-controls.id_trasa')}}</th>

                                                                <th class="text-center" title="{{__('projects.show-controls.tower_name_end_des')}}">{{__('projects.show-controls.tower_name_end')}}</th>
                                                                <th class="text-center"   title="{{__('projects.show-controls.stac_end')}}">{{__('projects.show-controls.stac')}}</th>
                                                                <th class="text-center"   title="{{__('projects.show-controls.id_trasa_end')}}">{{__('projects.show-controls.id_trasa')}}</th>


                                                                <th class="text-center">{{__('projects.show-controls.kongras_proc_gv')}}</th>
                                                                <th class="text-center">{{__('projects.show-controls.kongras_grr_vprk')}}</th>
                                                            </tr>
                                                            </thead>

                                                            <tbody>
                                                            @foreach($kongras['items'] as $item)
                                                                <tr>

                                                                        <td class="text-center">{{ $item['raspon_br'] ?? '' }}</td>


                                                                        <td class="text-center"   style="background-color: #ddffd9">{{ $item['start']['tower_name'] ?? '' }}</td>
                                                                        <td class="text-center"  style="background-color: #ddffd9">{{ number_format((float)($item['start']['stac_t'] ?? 0), 2, '.', '') }}</td>
                                                                        <td class="text-center"  style="background-color: #ddffd9">{{ $item['start']['id_trasa'] ?? '' }}</td>

                                                                        <td class="text-center"  style="background-color: #ffafaf">{{ $item['end']['tower_name'] ?? '' }}</td>
                                                                        <td class="text-center"  style="background-color: #ffafaf">{{ number_format((float)($item['end']['stac_t'] ?? 0), 2, '.', '') }}</td>
                                                                        <td class="text-center"  style="background-color: #ffafaf">{{ $item['end']['id_trasa'] ?? '' }}</td>

                                                                        <td class="text-center">{{ number_format((float)($item['proc_gv'] ?? 0), 2, '.', '') }}</td>
                                                                        <td class="text-center">{{ number_format((float)($item['grr_vprk'] ?? 0), 2, '.', '') }}</td>

                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>

                                                    </div>

                                                    @else
                                                        <div class="row">
                                                        <span
                                                            style="color: #00A000">{{__('projects.show-controls.kongras_ok')}}</span>
                                                        </div>
                                                    @endif


                                                </div>
                                            </div>

                                        {{--=========================================================--}}

                                        <button class="btn btn-success">  <b>{{ __('projects.show-controls.konelras') }}</b></button>
                                        <div class="card card-danger mb-3">
                                            <div class="card-body">


                                                @if(($konelras['count'] ?? 0) > 0)



                                                    <div class="row">
                                                        <span style="color: #a71d2a">{{__('projects.show-controls.konelras_no')}}</span>
                                                    </div>

                                                    <div class="row scrollmenu">

                                                        <table class="table_grid">

                                                            <thead>
                                                            <tr>

                                                                <th class="text-center">{{__('projects.show-controls.raspon')}}</th>

                                                                <th class="text-center" title="{{__('projects.show-controls.tower_name_start_des')}}">{{__('projects.show-controls.tower_name_start')}}</th>
                                                                <th class="text-center"  title="{{__('projects.show-controls.stac_start')}}">{{__('projects.show-controls.stac')}}</th>
                                                                <th class="text-center"   title="{{__('projects.show-controls.id_trasa_start')}}">{{__('projects.show-controls.id_trasa')}}</th>

                                                                <th class="text-center" title="{{__('projects.show-controls.tower_name_end_des')}}">{{__('projects.show-controls.tower_name_end')}}</th>
                                                                <th class="text-center"   title="{{__('projects.show-controls.stac_end')}}">{{__('projects.show-controls.stac')}}</th>
                                                                <th class="text-center"   title="{{__('projects.show-controls.id_trasa_end')}}">{{__('projects.show-controls.id_trasa')}}</th>


                                                                <th class="text-center">{{__('projects.show-controls.konelras_raspon')}}</th>
                                                                <th class="text-center">{{__('projects.show-controls.konelras_el_raspro')}}</th>
                                                                <th class="text-center">{{__('projects.show-controls.konelras_el_raszaj')}}</th>


                                                            </tr>
                                                            </thead>

                                                            <tbody>
                                                            @foreach($konelras['items'] as $item)
                                                                <tr>
                                                                    <td class="text-center">{{ $item['raspon_br'] ?? '' }}</td>


                                                                    <td class="text-center"   style="background-color: #ddffd9">{{ $item['start']['tower_name'] ?? '' }}</td>
                                                                    <td class="text-center"  style="background-color: #ddffd9">{{ number_format((float)($item['start']['stac_t'] ?? 0), 2, '.', '') }}</td>
                                                                    <td class="text-center"  style="background-color: #ddffd9">{{ $item['start']['id_trasa'] ?? '' }}</td>

                                                                    <td class="text-center"  style="background-color: #ffafaf">{{ $item['end']['tower_name'] ?? '' }}</td>
                                                                    <td class="text-center"  style="background-color: #ffafaf">{{ number_format((float)($item['end']['stac_t'] ?? 0), 2, '.', '') }}</td>
                                                                    <td class="text-center"  style="background-color: #ffafaf">{{ $item['end']['id_trasa'] ?? '' }}</td>

                                                                    <td class="text-center">{{ number_format((float)$item['raspon'], 2, '.', '') }}</td>
                                                                    <td class="text-center">{{ number_format((float)$item['el_raspro'], 2, '.', '') }}</td>
                                                                    <td class="text-center">{{ number_format((float)$item['el_raszaj'], 2, '.', '') }}</td>

                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>

                                                    </div>

                                                @else
                                                    <div class="row">
                                                        <span
                                                            style="color: #00A000">{{__('projects.show-controls.konelras_ok')}}</span>
                                                    </div>
                                                @endif


                                            </div>
                                        </div>

                                        {{--=========================================================--}}

                                        <button class="btn btn-success">  <b>{{ __('projects.show-controls.konsrras') }}</b></button>
                                        <div class="card card-danger mb-3">
                                            <div class="card-body">

                                                @if(($konsrras['count'] ?? 0) > 0)

                                                    <div class="row">
                                                        <span style="color: #a71d2a">
                                                            {{ __('projects.show-controls.konsrras_no') }}
                                                        </span>
                                                    </div>

                                                    <div class="row scrollmenu">
                                                        <table class="table_grid">
                                                            <thead>
                                                            <tr>
                                                                <th class="text-center">{{__('projects.show-controls.raspon')}}</th>

                                                                <th class="text-center" title="{{__('projects.show-controls.tower_name_start_des')}}">{{__('projects.show-controls.tower_name_start')}}</th>
                                                                <th class="text-center"  title="{{__('projects.show-controls.stac_start')}}">{{__('projects.show-controls.stac')}}</th>
                                                                <th class="text-center"   title="{{__('projects.show-controls.id_trasa_start')}}">{{__('projects.show-controls.id_trasa')}}</th>

                                                                <th class="text-center" title="{{__('projects.show-controls.tower_name_end_des')}}">{{__('projects.show-controls.tower_name_end')}}</th>
                                                                <th class="text-center"   title="{{__('projects.show-controls.stac_end')}}">{{__('projects.show-controls.stac')}}</th>
                                                                <th class="text-center"   title="{{__('projects.show-controls.id_trasa_end')}}">{{__('projects.show-controls.id_trasa')}}</th>

                                                                <th class="text-center"   title="{{__('projects.show-controls.konsrras_sre_ras')}}">{{__('projects.show-controls.konsrras_sre_ras')}}</th>
                                                                <th class="text-center"   title="{{__('projects.show-controls.konsrras_s_ra_st')}}">{{__('projects.show-controls.konsrras_s_ra_st')}}</th>
                                                                <th class="text-center"   title="{{__('projects.show-controls.konsrras_sr_razlik')}}">{{__('projects.show-controls.konsrras_sr_razlik')}}</th>

                                                            </tr>
                                                            </thead>

                                                            <tbody>
                                                            @foreach($konsrras['items'] as $item)
                                                                <tr>
                                                                    <td class="text-center">
                                                                        {{ $item['raspon_br'] ?? '' }}
                                                                    </td>

                                                                    <td class="text-center" style="background-color: #ddffd9">
                                                                        {{ $item['start']['tower_name'] ?? '' }}
                                                                    </td>
                                                                    <td class="text-center" style="background-color: #ddffd9">
                                                                        {{ number_format((float)($item['start']['stac_t'] ?? 0), 2, '.', '') }}
                                                                    </td>
                                                                    <td class="text-center" style="background-color: #ddffd9">
                                                                        {{ $item['start']['id_trasa'] ?? '' }}
                                                                    </td>

                                                                    <td class="text-center" style="background-color: #ffafaf">
                                                                        {{ $item['end']['tower_name'] ?? '' }}
                                                                    </td>
                                                                    <td class="text-center" style="background-color: #ffafaf">
                                                                        {{ number_format((float)($item['end']['stac_t'] ?? 0), 2, '.', '') }}
                                                                    </td>
                                                                    <td class="text-center" style="background-color: #ffafaf">
                                                                        {{ $item['end']['id_trasa'] ?? '' }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ number_format($item['sr_raspon'], 2, '.', '') }}
                                                                    </td>
                                                                    <td class="text-center">
                                                                        {{ number_format($item['sr_ras_st'], 2, '.', '') }}
                                                                    </td>
                                                                    <td class="text-center">
                                                                        {{ number_format($item['sr_razlik'], 2, '.', '') }}
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                @else
                                                    <div class="row">
                                                            <span style="color: #00A000">
                                                                {{ __('projects.show-controls.konsrras_ok') }}
                                                            </span>
                                                    </div>
                                                @endif

                                            </div>
                                        </div>

                                        {{--=========================================================--}}
                                        {{-- ========================================== --}}
                                        {{-- KONAGOT - Контрола на агли на отклон       --}}
                                        {{-- ========================================== --}}

                                        <button class="btn btn-success">
                                            <b>{{ __('projects.show-controls.konagot_angles') }}</b>
                                        </button>
                                        <div class="card card-danger mb-3">
                                            <div class="card-body">

                                                @if(($konagot['angles']['count'] ?? 0) > 0)

                                                    <div class="row">
                                                    <span style="color: #a71d2a">
                                                        {{ __('projects.show-controls.konagot_angles_no') }}
                                                    </span>
                                                    </div>

                                                    <div class="row scrollmenu">
                                                        <table class="table_grid">
                                                            <thead>
                                                            <tr>
                                                                <th class="text-center">{{ __('projects.show-controls.br_stolb') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.tower_name') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.stac') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.id_trasa') }}</th>

                                                                <th class="text-center">{{ __('projects.show-controls.konagot_agol_kr1') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.konagot_agol_ot1') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.konagot_zab_ot1') }}</th>

                                                                <th class="text-center">{{ __('projects.show-controls.konagot_agol_kr2') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.konagot_agol_ot2') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.konagot_zab_ot2') }}</th>

                                                                <th class="text-center">{{ __('projects.show-controls.konagot_tez_teg') }}</th>
                                                            </tr>
                                                            </thead>

                                                            <tbody>
                                                            @foreach($konagot['angles']['items'] as $item)
                                                                <tr>
                                                                    <td class="text-center">
                                                                        {{ $item['br_stolb'] ?? '' }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ $item['tower_name'] ?? '' }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ number_format((float)($item['stac_t'] ?? 0), 2, '.', '') }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ $item['id_trasa'] ?? '' }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ number_format((float)($item['agol_kr1'] ?? 0), 2, '.', '') }}
                                                                    </td>

                                                                    <td class="text-center"
                                                                        style="{{ ($item['agol_ot1'] ?? 0) > ($item['agol_kr1'] ?? 0) ? 'background-color: #ffafaf' : '' }}">
                                                                        {{ number_format((float)($item['agol_ot1'] ?? 0), 2, '.', '') }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        @if($item['zab_ot1'] ?? false)
                                                                            <i class="fas fa-check" style="color: #a71d2a;"></i>
                                                                        @endif
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ number_format((float)($item['agol_kr2'] ?? 0), 2, '.', '') }}
                                                                    </td>

                                                                    <td class="text-center"
                                                                        style="{{ ($item['agol_ot2'] ?? 0) > ($item['agol_kr2'] ?? 0) ? 'background-color: #ffafaf' : '' }}">
                                                                        {{ number_format((float)($item['agol_ot2'] ?? 0), 2, '.', '') }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        @if($item['zab_ot2'] ?? false)
                                                                            <i class="fas fa-check" style="color: #a71d2a;"></i>
                                                                        @endif
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ number_format((float)($item['tez_teg'] ?? 0), 2, '.', '') }}
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                @else
                                                    <div class="row">
                                                    <span style="color: #00A000">
                                                        {{ __('projects.show-controls.konagot_angles_ok') }}
                                                    </span>
                                                    </div>
                                                @endif

                                            </div>
                                        </div>


                                        {{-- ========================================== --}}
                                        {{-- KONAGOT - Контрола на струјни мостови      --}}
                                        {{-- ========================================== --}}

                                        <button class="btn btn-success">
                                            <b>{{ __('projects.show-controls.konagot_bridges') }}</b>
                                        </button>
                                        <div class="card card-danger mb-3">
                                            <div class="card-body">

                                                @if(($konagot['bridges']['count'] ?? 0) > 0)

                                                    <div class="row">
                                                    <span style="color: #a71d2a">
                                                        {{ __('projects.show-controls.konagot_bridges_no') }}
                                                    </span>
                                                    </div>

                                                    <div class="row scrollmenu">
                                                        <table class="table_grid">
                                                            <thead>
                                                            <tr>
                                                                <th class="text-center">{{ __('projects.show-controls.br_stolb') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.tower_name') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.stac') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.id_trasa') }}</th>

                                                                <th class="text-center">{{ __('projects.show-controls.konagot_agol_tr') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.konagot_sig_rh1') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.konagot_sig_rv2') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.konagot_agol_pr') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.konagot_sig_rh2') }}</th>

                                                                <th class="text-center">{{ __('projects.show-controls.konagot_ras_pres') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.konagot_ras_sig2') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.konagot_razlika') }}</th>
                                                            </tr>
                                                            </thead>

                                                            <tbody>
                                                            @foreach($konagot['bridges']['items'] as $item)
                                                                @php
                                                                    $razlika = (float)($item['ras_pres'] ?? 0)
                                                                            - (float)($item['ras_sig2'] ?? 0);
                                                                @endphp

                                                                <tr>
                                                                    <td class="text-center">
                                                                        {{ $item['br_stolb'] ?? '' }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ $item['tower_name'] ?? '' }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ number_format((float)($item['stac_t'] ?? 0), 2, '.', '') }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ $item['id_trasa'] ?? '' }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ number_format((float)($item['agol_tr'] ?? 0), 2, '.', '') }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ number_format((float)($item['sig_rh1'] ?? 0), 2, '.', '') }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ number_format((float)($item['sig_rv2'] ?? 0), 2, '.', '') }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ number_format((float)($item['agol_pr'] ?? 0), 2, '.', '') }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ number_format((float)($item['sig_rh2'] ?? 0), 2, '.', '') }}
                                                                    </td>

                                                                    <td class="text-center" style="background-color: #ffafaf">
                                                                        {{ number_format((float)($item['ras_pres'] ?? 0), 2, '.', '') }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ number_format((float)($item['ras_sig2'] ?? 0), 2, '.', '') }}
                                                                    </td>

                                                                    <td class="text-center" style="color: #a71d2a">
                                                                        {{ number_format($razlika, 2, '.', '') }}
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                @else
                                                    <div class="row">
                                                    <span style="color: #00A000">
                                                        {{ __('projects.show-controls.konagot_bridges_ok') }}
                                                    </span>
                                                    </div>
                                                @endif

                                            </div>
                                        </div>
                                        {{--=========================================================--}}
                                        {{-- KONSILI - Контрола на сили на столбовите --}}
                                        {{--=========================================================--}}

                                        <button class="btn btn-success">
                                            <b>{{ __('projects.show-controls.konsili') }}</b>
                                        </button>

                                        <div class="card card-danger mb-3">
                                            <div class="card-body">

                                                @if(!isset($konsili))

                                                    <div class="row">
                                                        <span style="color: #a71d2a">{{ __('projects.show-controls.konsili_not_calculated') }}</span>
                                                    </div>

                                                @elseif(($konsili['count'] ?? 0) > 0)

                                                    <div class="row">
                                                        <span style="color: #a71d2a">{{ __('projects.show-controls.konsili_no') }} ({{ $konsili['count'] }})</span>
                                                    </div>

                                                    <div class="row scrollmenu">

                                                        <table class="table_grid">

                                                            <thead>
                                                            <tr>
                                                                <th class="text-center">{{ __('projects.show-controls.br_stolb') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.tower_name') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.stac') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.id_trasa') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.konsili_force') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.konsili_calculated') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.konsili_allowed') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.konsili_difference') }}</th>
                                                                <th class="text-center">{{ __('projects.show-controls.konsili_percentage') }}</th>
                                                            </tr>
                                                            </thead>

                                                            <tbody>

                                                            @foreach($konsili['items'] as $item)

                                                                @foreach($item['forces'] as $force)

                                                                    <tr>

                                                                        @if($loop->first)
                                                                            <td class="text-center" rowspan="{{ count($item['forces']) }}" style="vertical-align: middle">{{ $item['br_stolb'] }}</td>
                                                                            <td class="text-center" rowspan="{{ count($item['forces']) }}" style="vertical-align: middle">{{ $item['tower_name'] }}</td>
                                                                            <td class="text-center" rowspan="{{ count($item['forces']) }}" style="vertical-align: middle">{{ number_format($item['stac_t'], 2, '.', '') }}</td>
                                                                            <td class="text-center" rowspan="{{ count($item['forces']) }}" style="vertical-align: middle">{{ $item['id_trasa'] }}</td>
                                                                        @endif

                                                                        {{-- Ознака на силата --}}
                                                                        <td class="text-center"><b>{{ strtoupper($force['force']) }}</b></td>
                                                                        {{-- Пресметана сила --}}
                                                                        <td class="text-center" style="background-color: #ffafaf">{{ number_format($force['calculated'], 2, '.', '') }}</td>
                                                                        {{-- Дозволена сила --}}
                                                                        <td class="text-center">{{ number_format($force['allowed'], 2, '.', '') }}</td>
                                                                        {{-- Пречекорување --}}
                                                                        <td class="text-center" style="color: #a71d2a; font-weight: bold">{{ number_format($force['difference'], 2, '.', '') }}</td>
                                                                        {{-- Искористеност --}}
                                                                        <td class="text-center" style="color: #a71d2a; font-weight: bold">
                                                                            @if($force['percentage'] !== null)
                                                                                {{ number_format($force['percentage'], 2, '.', '') }}%
                                                                            @else
                                                                                —
                                                                            @endif

                                                                        </td>

                                                                    </tr>

                                                                @endforeach

                                                            @endforeach

                                                            </tbody>

                                                        </table>

                                                    </div>

                                                @else

                                                    <div class="row"><span style="color: #00A000">{{ __('projects.show-controls.konsili_ok') }}</span></div>

                                                @endif

                                            </div>
                                        </div>

                                        {{--=========================================================--}}
                                        {{--=========================================================--}}

                                        {{-- KONVIS - Контрола на висината на спроводниците над теренот --}}


                                            <button class="btn btn-success">
                                                <b>{{ __('projects.show-controls.konvis') }}</b>
                                            </button>


                                        <div class="card card-danger mb-3">
                                            <div class="card-body">

                                                @if(($konvis['count'] ?? 0) > 0)

                                                    {{-- Порака кога има недозволени висини --}}
                                                    <div class="row">
                                                    <span style="color: #a71d2a">
                                                        {{ __('projects.show-controls.konvis_no') }}
                                                    </span>
                                                    </div>

                                                    {{-- Табела со грешки --}}
                                                    <div class="row scrollmenu">

                                                        <table class="table_grid">

                                                            <thead>
                                                            <tr>
                                                                <th class="text-center">
                                                                    {{ __('projects.show-controls.br_raspon') }}
                                                                </th>

                                                                <th class="text-center">
                                                                    {{ __('projects.show-controls.stac_ter') }}
                                                                </th>

                                                                <th class="text-center">
                                                                    {{ __('projects.show-controls.kota_ter') }}
                                                                </th>

                                                                <th class="text-center">
                                                                    {{ __('projects.show-controls.visina_p') }}
                                                                </th>

                                                                <th class="text-center">
                                                                    {{ __('projects.show-controls.visina_zj') }}
                                                                </th>

                                                                <th class="text-center">
                                                                    {{ __('projects.show-controls.razlika_v') }}
                                                                </th>

                                                                <th class="text-center">
                                                                    {{ __('projects.show-controls.vis_pro1') }}
                                                                </th>

                                                                <th class="text-center">
                                                                    {{ __('projects.show-controls.vis_pro2') }}
                                                                </th>
                                                            </tr>
                                                            </thead>

                                                            <tbody>

                                                            @foreach(($konvis['items'] ?? []) as $item)

                                                                <tr>

                                                                    {{-- Број на распон --}}
                                                                    <td class="text-center">
                                                                        {{ $item['br_raspon'] }}
                                                                    </td>

                                                                    {{-- Стационажа на теренот --}}
                                                                    <td class="text-end">
                                                                        {{ number_format($item['stac_ter'], 2, '.', '') }}
                                                                    </td>

                                                                    {{-- Кота на теренот --}}
                                                                    <td class="text-end">
                                                                        {{ number_format($item['kota_ter'], 2, '.', '') }}
                                                                    </td>

                                                                    {{-- Минимална висина на спроводник --}}
                                                                    <td class="text-end"
                                                                        style="color: #a71d2a; font-weight: bold">
                                                                        {{ number_format($item['visina_p'], 2, '.', '') }}
                                                                    </td>

                                                                    {{-- Висина на заштитно јаже --}}
                                                                    <td class="text-end">
                                                                        {{ number_format($item['visina_zj'], 2, '.', '') }}
                                                                    </td>

                                                                    {{-- Недостаток до дозволената висина --}}
                                                                    <td class="text-end"
                                                                        style="color: #a71d2a; font-weight: bold">
                                                                        {{ number_format($item['razlika_v'], 2, '.', '') }}
                                                                    </td>

                                                                    {{-- Висина за првата состојба --}}
                                                                    <td class="text-end">
                                                                        {{ number_format($item['vis_pro1'], 2, '.', '') }}
                                                                    </td>

                                                                    {{-- Висина за втората состојба --}}
                                                                    <td class="text-end">
                                                                        {{ number_format($item['vis_pro2'], 2, '.', '') }}
                                                                    </td>

                                                                </tr>

                                                            @endforeach

                                                            </tbody>

                                                        </table>

                                                    </div>

                                                @else

                                                    {{-- Порака кога сите висини се дозволени --}}
                                                    <div class="row">
                                                                <span style="color: #00A000">
                                                                    {{ __('projects.show-controls.konvis_ok') }}
                                                                </span>
                                                    </div>

                                                @endif

                                            </div>
                                        </div>
                                        {{--=========================================================--}}



                                        {{--=========================================================--}}


                                    </div>


                                </div>



                                {{--=========================================================--}}
                            </div>
                        </div>



                    </div>
                    {{--=========================================================--}}


                </div>

            </div>
        </section>
        <!-- /.Main content -->
    </div>
    <!-- /.Content Wrapper. Contains page content -->
@endsection







