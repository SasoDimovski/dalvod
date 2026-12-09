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
    $tower_tip_point = $point->tower->name ?? old('id_tower_');
    $id_trafo_point = $point->id_trafo ?? old('id_trafo');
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
    $url_return_points = $url . '/edit_points/' . $id;

    $url_import_points = $url . '/import_points/' . $id;
    $url_delete_imported_points = $url . '/delete_imported_points';

    $url_edit_point = $url . '/edit_point/' . $id;;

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
                         style="width:100%">

                        <div class="toast toast-error" aria-live="assertive" style="width:100%">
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
                        <form class="needs-validation" role="form" id="form_edit" name="form_edit"
                              action="{{$url_action_points}}"
                              method="POST" enctype="multipart/form-data" autocomplete="off">

                            <input type="hidden" id="id" name="id" value="{{$id}}">
                            <input type="hidden" id="id_point" name="id_point" value="{{$id_point}}">
                            <input type="hidden" id="url_return" name="url_return" value="{{$url_return_points}}">
                            <input type="hidden" id="message_error" name="message_error" value="{{ $message_error }}">
                            <input type="hidden" id="message_success" name="message_success" value="{{ $message_success }}">
                            <input type="hidden" id="query" name="query" value="{{$query}}">


                            {{csrf_field()}}
                            @method('POST')
                            <div class="card {{ $id_point ? 'border-danger bg-success text-white' : '' }}">


                                <div class="card-header">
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
                                <div class="card-body">
                                    {{--=========================================================--}}
                                    <div class="row">
                                        <div class="col-sm-2">
                                            <?php
                                            $input_value = $stac_t_point;
                                            $input_name = 'stac_t';
                                            $input_id = 'stac_t';
                                            $input_desc = __('projects.edit-points.stacionaza');
                                            $input_desc_long = __('projects.edit-points.stacionaza_des');
                                            $input_maxlength = 7;
                                            $input_readonly = '';
                                            $input_css = 'text-red';
                                            $input_mandatory = '*'; //*
                                            $input_style = 'width: 80%;';
                                            ?>
                                            <div class="form-group">
                                                <label for="{{$input_id}}" class="{{$input_css}}" title="{{$input_desc_long}}">{{$input_desc}}
                                                    {{$input_mandatory}}</label>
                                                <input type="text" id="{{$input_id}}" name="{{$input_name}}"
                                                       style="{{$input_style}}"
                                                       class="form-control only-decimal" value="{{$input_value}}"
                                                       maxlength="{{$input_maxlength}}" {{$input_readonly}}>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <?php
                                            $input_value = $kota_t_point;
                                            $input_name = 'kota_t';
                                            $input_id = 'kota_t';
                                            $input_desc = __('projects.edit-points.kota');
                                            $input_desc_long = __('projects.edit-points.kota_des');
                                            $input_maxlength = 7;
                                            $input_readonly = '';
                                            $input_css = 'text-red';
                                            $input_mandatory = '*'; //*
                                            $input_style = 'width: 80%;';
                                            ?>
                                            <div class="form-group">
                                                <label for="{{$input_id}}" class="{{$input_css}}" title="{{$input_desc_long}}">{{$input_desc}}
                                                    {{$input_mandatory}}</label>
                                                <input type="text" id="{{$input_id}}" name="{{$input_name}}"
                                                       style="{{$input_style}}"
                                                       class="form-control only-decimal" value="{{$input_value}}"
                                                       maxlength="{{$input_maxlength}}" {{$input_readonly}}>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <?php
                                            $input_value = $agol_tr_point;
                                            $input_name = "agol_tr";
                                            $input_id = "agol_tr";
                                            $input_desc = __('projects.edit-points.agol');
                                            $input_desc_long = __('projects.edit-points.agol_des');
                                            $input_maxlength = 7;
                                            $input_readonly = '';
                                            $input_css = '';
                                            $input_mandatory = ''; //*
                                            $input_style = 'width: 80%;';
                                            ?>
                                            <div class="form-group">
                                                <label for="{{$input_id}}" class="{{$input_css}}" title="{{$input_desc_long}}">{{$input_desc}}
                                                    {{$input_mandatory}}</label>
                                                <input type="text" id="{{$input_id}}" name="{{$input_name}}"
                                                       style="{{$input_style}}"
                                                       class="form-control only-decimal" value="{{$input_value}}"
                                                       maxlength="{{$input_maxlength}}" {{$input_readonly}}>
                                            </div>
                                        </div>

                                        @if(!$id_trafo_point)
                                        <div class="col-sm-4">
                                            <?php
                                            $input_value = $tower_tip_point;
                                            $input_name = "id_tower_";
                                            $input_id = "id_tower_";

                                            $input_value_hidden = $id_tower_point;
                                            $input_name_hidden = "id_tower";
                                            $input_id_hidden = "id_tower";

                                            $input_desc = __('projects.edit-points.tower');
                                                $input_desc_long = __('projects.edit-points.tower_des');
                                            $input_readonly = 'readonly';
                                            $input_css = '';
                                            $input_mandatory = ''; //*
                                            ?>
                                            <div class="form-group">

                                                <label
                                                    class="{{ $input_css }}" title="{{$input_desc_long}}">{{ $input_desc }} {{$input_mandatory}}</label>
                                                <div class="d-flex align-items-center">
                                                    <!-- INPUT -->
                                                    <input type="hidden"
                                                           id="{{ $input_id_hidden }}"
                                                           name="{{ $input_name_hidden }}"
                                                           value="{{ $input_value_hidden }}">
                                                    <input type="text"
                                                           id="{{ $input_id}}"
                                                           name="{{ $input_name}}"
                                                           class="form-control"
                                                           value="{{ $input_value}}"
                                                           maxlength="{{$input_maxlength}}"
                                                           {{$input_readonly}}
                                                           style="{{$input_style}}">
                                                    <!-- BUTTON 1 -->
                                                    <button type="button" class="btn btn-success ml-2 modal90"
                                                            onclick="getContentIDCustom('{{ $url_edit_towers.'/'.$id }}?name=id_tower&value='+ (document.getElementById('{{ $input_id_hidden }}').value || ''),'ModalShow','{{ __('projects.edit-endpoints.list_towers') }}',true);">
                                                        <i class="fa fa-arrow-alt-circle-right"
                                                           title="{{ __('projects.edit-endpoints.chose_tower') }}"></i>
                                                    </button>
                                                    <!-- BUTTON 2 -->
                                                    <button type="button" class="btn btn-danger ml-2"
                                                            onclick=" deleteElementSelected('id_tower')">
                                                        <i class="fa fa-trash"
                                                           title="{{__('projects.edit-endpoints.delete')}}"></i>
                                                    </button>
                                                </div>

                                            </div>

                                        </div>
                                        @endif

                                    </div>






                                    <div class="row">
                                        <div class="col-sm-4">
                                            <?php

                                            $input_value = $insulator1_tip_point;
                                            $input_name = "id_insulator1_";
                                            $input_id = "id_insulator1_";

                                            $input_value_hidden = $id_insulator1_point;
                                            $input_name_hidden = "id_insulator1";
                                            $input_id_hidden = "id_insulator1";


                                            $input_desc = __('projects.edit-points.insulator1');
                                            $input_desc_long = __('projects.edit-points.insulator1_des');
                                            $input_readonly = 'readonly';
                                            $input_css = '';
                                            $input_mandatory = ''; //*

                                            ?>
                                            <div class="form-group">

                                                <label
                                                    class="{{ $input_css }}"  title="{{$input_desc_long}}">{{ $input_desc }} {{$input_mandatory}}</label>
                                                <div class="d-flex align-items-center">
                                                    <!-- INPUT -->
                                                    <input type="hidden"
                                                           id="{{ $input_id_hidden }}"
                                                           name="{{ $input_name_hidden }}"
                                                           value="{{ $input_value_hidden }}">
                                                    <input type="text"
                                                           id="{{ $input_id}}"
                                                           name="{{ $input_name}}"
                                                           class="form-control"
                                                           value="{{ $input_value}}"
                                                           maxlength="{{$input_maxlength}}"
                                                           {{$input_readonly}}
                                                           style="{{$input_style}}">
                                                    <!-- BUTTON 1 -->
                                                    <button type="button" class="btn btn-success ml-2 modal90"
                                                            onclick="  getContentIDCustom('{{ $url_edit_insulators.'/'.$id }}?name=id_insulator1&value='+ (document.getElementById('{{ $input_id_hidden }}').value || ''),'ModalShow','{{ __('projects.edit-endpoints.list_insulators') }}',true);">
                                                        <i class="fa fa-arrow-alt-circle-right"
                                                           title="{{ __('projects.edit-endpoints.chose_insulator') }}"></i>
                                                    </button>
                                                    <!-- BUTTON 2 -->
                                                    <button type="button" class="btn btn-danger ml-2"
                                                            onclick=" deleteElementSelected('id_insulator1')">
                                                        <i class="fa fa-trash"
                                                           title="{{__('projects.edit-endpoints.delete')}}"></i>
                                                    </button>
                                                </div>

                                            </div>

                                        </div>
                                        @if(!$id_trafo_point)

                                        <div class="col-sm-4">
                                            <?php

                                            $input_value = $insulator2_tip_point;
                                            $input_name = "id_insulator2_";
                                            $input_id = "id_insulator2_";

                                            $input_value_hidden = $id_insulator2_point;
                                            $input_name_hidden = "id_insulator2";
                                            $input_id_hidden = "id_insulator2";


                                            $input_desc = __('projects.edit-points.insulator2');
                                            $input_desc_long = __('projects.edit-points.insulator2_des');
                                            $input_readonly = 'readonly';
                                            $input_css = '';
                                            $input_mandatory = ''; //*

                                            ?>
                                            <div class="form-group">

                                                <label
                                                    class="{{ $input_css }}"   title="{{$input_desc_long}}">{{ $input_desc }} {{$input_mandatory}}</label>
                                                <div class="d-flex align-items-center">
                                                    <!-- INPUT -->
                                                    <input type="hidden"
                                                           id="{{ $input_id_hidden }}"
                                                           name="{{ $input_name_hidden }}"
                                                           value="{{ $input_value_hidden }}">
                                                    <input type="text"
                                                           id="{{ $input_id}}"
                                                           name="{{ $input_name}}"
                                                           class="form-control"
                                                           value="{{ $input_value}}"
                                                           maxlength="{{$input_maxlength}}"
                                                           {{$input_readonly}}
                                                           style="{{$input_style}}">
                                                    <!-- BUTTON 1 -->
                                                    <button type="button" class="btn btn-success ml-2 modal90"
                                                            onclick="  getContentIDCustom('{{ $url_edit_insulators.'/'.$id }}?name=id_insulator2&value='+ (document.getElementById('{{ $input_id_hidden }}').value || ''),'ModalShow','{{ __('projects.edit-endpoints.list_insulators') }}',true);">
                                                        <i class="fa fa-arrow-alt-circle-right"
                                                           title="{{ __('projects.edit-endpoints.chose_insulator') }}"></i>
                                                    </button>
                                                    <!-- BUTTON 2 -->
                                                    <button type="button" class="btn btn-danger ml-2"
                                                            onclick=" deleteElementSelected('id_insulator2')">
                                                        <i class="fa fa-trash"
                                                           title="{{__('projects.edit-endpoints.delete')}}"></i>
                                                    </button>
                                                </div>

                                            </div>

                                        </div>
                                        @endif




                                    </div>
                                    {{--=========================================================--}}
                                    <div class="row">
                                        <div class="col-sm-2">
                                            <?php
                                            $input_value = $nap_pro_point;
                                            $input_name = "nap_pro";
                                            $input_id = "nap_pro";
                                            $input_desc = __('projects.edit-points.nap_pro');
                                            $input_desc_long = __('projects.edit-points.nap_pro_des');
                                            $input_maxlength = 7;
                                            $input_readonly = '';
                                            $input_css = '';
                                            $input_mandatory = ''; //*
                                            $input_style = 'width: 60%;';
                                            ?>
                                            <div class="form-group">
                                                <label for="{{$input_id}}" class="{{$input_css}}" title="{{$input_desc_long}}">{{$input_desc}}
                                                    {{$input_mandatory}}</label>
                                                <input type="text" id="{{$input_id}}" name="{{$input_name}}"
                                                       style="{{$input_style}}"
                                                       class="form-control only-decimal" value="{{$input_value}}"
                                                       maxlength="{{$input_maxlength}}" {{$input_readonly}}>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <?php
                                            $input_value = $nap_zaj_point;
                                            $input_name = "nap_zaj";
                                            $input_id = "nap_zaj";
                                            $input_desc = __('projects.edit-points.nap_zaj');
                                            $input_desc_long = __('projects.edit-points.nap_zaj_des');
                                            $input_maxlength = 7;
                                            $input_readonly = '';
                                            $input_css = '';
                                            $input_mandatory = ''; //*
                                            $input_style = 'width: 60%;';
                                            ?>
                                            <div class="form-group">
                                                <label for="{{$input_id}}" class="{{$input_css}}"  title="{{$input_desc_long}}">{{$input_desc}}
                                                    {{$input_mandatory}}</label>
                                                <input type="text" id="{{$input_id}}" name="{{$input_name}}"
                                                       style="{{$input_style}}"
                                                       class="form-control only-decimal" value="{{$input_value}}"
                                                       maxlength="{{$input_maxlength}}" {{$input_readonly}}>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <?php
                                            $input_value = $nap_zaj2_point;
                                            $input_name = "nap_zaj2";
                                            $input_id = "nap_zaj2";
                                            $input_desc = __('projects.edit-points.nap_zaj2');
                                            $input_desc_long = __('projects.edit-points.nap_zaj2_des');
                                            $input_maxlength = 7;
                                            $input_readonly = '';
                                            $input_css = '';
                                            $input_mandatory = ''; //*
                                            $input_style = 'width: 60%;';
                                            ?>
                                            <div class="form-group">
                                                <label for="{{$input_id}}" class="{{$input_css}}"  title="{{$input_desc_long}}">{{$input_desc}}
                                                    {{$input_mandatory}}</label>
                                                <input type="text" id="{{$input_id}}" name="{{$input_name}}"
                                                       style="{{$input_style}}"
                                                       class="form-control only-decimal" value="{{$input_value}}"
                                                       maxlength="{{$input_maxlength}}" {{$input_readonly}}>
                                            </div>
                                        </div>
                                    </div>
                                        <div class="row">
                                        <div class="col-sm-2">
                                            <?php
                                            $input_value = $kndt_point;
                                            $input_name = "kndt";
                                            $input_id = "kndt";
                                            $input_desc = __('projects.edit-points.kndt');
                                            $input_desc_long = __('projects.edit-points.kndt_des');
                                            $input_maxlength = 7;
                                            $input_readonly = '';
                                            $input_css = '';
                                            $input_mandatory = ''; //*
                                            $input_style = 'width: 60%;';
                                            ?>
                                            <div class="form-group">
                                                <label for="{{$input_id}}" class="{{$input_css}}"  title="{{$input_desc_long}}">{{$input_desc}}
                                                    {{$input_mandatory}}</label>
                                                <input type="text" id="{{$input_id}}" name="{{$input_name}}"
                                                       style="{{$input_style}}"
                                                       class="form-control only-decimal" value="{{$input_value}}"
                                                       maxlength="{{$input_maxlength}}" {{$input_readonly}}>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <?php
                                            $input_value = $kidt_point;
                                            $input_name = "kidt";
                                            $input_id = "kidt";
                                            $input_desc = __('projects.edit-points.kidt');
                                            $input_desc_long = __('projects.edit-points.kidt_des');
                                            $input_maxlength = 7;
                                            $input_readonly = '';
                                            $input_css = '';
                                            $input_mandatory = ''; //*
                                            $input_style = 'width: 60%;';
                                            ?>
                                            <div class="form-group">
                                                <label for="{{$input_id}}" class="{{$input_css}}"  title="{{$input_desc_long}}">{{$input_desc}}
                                                    {{$input_mandatory}}</label>
                                                <input type="text" id="{{$input_id}}" name="{{$input_name}}"
                                                       style="{{$input_style}}"
                                                       class="form-control only-decimal" value="{{$input_value}}"
                                                       maxlength="{{$input_maxlength}}" {{$input_readonly}}>
                                            </div>
                                        </div>


                                        <div class="col-sm-2">
                                            <?php
                                            $input_value = $priv_point;
                                            $input_name = "priv";
                                            $input_id = "priv";
                                            $input_desc = __('projects.edit-points.priv');
                                            $input_desc_long = __('projects.edit-points.priv_des');
                                            $input_maxlength = 7;
                                            $input_readonly = '';
                                            $input_css = '';
                                            $input_mandatory = ''; //*
                                            $input_style = 'width: 60%;';
                                            ?>
                                            <div class="form-group">
                                                <label for="{{$input_id}}" class="{{$input_css}}"  title="{{$input_desc_long}}">{{$input_desc}}
                                                    {{$input_mandatory}}</label>
                                                <input type="text" id="{{$input_id}}" name="{{$input_name}}"
                                                       style="{{$input_style}}"
                                                       class="form-control only-decimal" value="{{$input_value}}"
                                                       maxlength="{{$input_maxlength}}" {{$input_readonly}}>
                                            </div>
                                        </div>


                                            <div class="col-sm-2 d-flex justify-content-end align-items-end">
                                                @if ($id_point)
                                                    <button type="submit"
                                                            class="btn btn-submit btn-warning float-right mb-3">
                                                        {{__('projects.edit-points.edit_element')}}
                                                    </button>
                                                @else
                                                    <button type="submit"
                                                            class="btn btn-submit btn-success float-right mb-3">
                                                        {{__('projects.edit-points.add_element')}}
                                                    </button>
                                                @endif
                                            </div>

                                    </div>



                                    {{--=========================================================--}}
                                </div>
                            </div>
                        </form>

                        @php
                            $trasaPoints = $pointsGR->map(function($row) use ($url_edit_point, $url_show_tower, $query, $module) {

                                $isTrafo = !empty($row->id_trafo);

                                                           $elementHeight = $isTrafo
                                        ? (float) (optional($row->trafo)->visina_zj ?? 0)
                                        : (
                                            (float) (optional($row->tower)->vis ?? 0)
                                            +
                                            (float) (optional($row->tower)->vig ?? 0)
                                        );

                                return [
                                    'x'   => (float) $row->stac_t,
                                    'y'   => (float) $row->kota_t,
                                    'id'  => (int) $row->id,
                                    'url' => $url_edit_point . '/' . $row->id . ($query ? '?' . $query : ''),

                                    'tower_vis' => $elementHeight,

                                    'agol_tr' => $isTrafo
                                        ? 0
                                        : (float) (optional($row->tower)->angle ?? 0),

                                    'tower_id' => $isTrafo
                                        ? (int) $row->id_trafo
                                        : (int) optional($row->tower)->id,

                                    'tower_url' => (!$isTrafo && !empty(optional($row->tower)->id))
                                        ? ($url_show_tower . '/' . optional($row->tower)->id . ($query ? '?' . $query : ''))
                                        : null,

                                    'tower_title' => $isTrafo
                                        ? 'Trafo'
                                        : ($module->title ?? 'Tower'),

                                    'is_trafo' => $isTrafo,
                                ];
                            })->values();

                                $activePoint = !empty($point) && !empty($point->id)
        ? [
            'id' => (int) $point->id,
            'x'  => (float) $point->stac_t,
            'y'  => (float) $point->kota_t,
            'url'=> $url_edit_point . '/' . $point->id. '?' .$query,
        ]
        : null;
                        @endphp

                        <div class="card card-primary mt-3">
                            <div class="card-header">
                                <h3 class="card-title">{{ __('projects.edit-points.profile') }}</h3>
                            </div>
                            <div class="card-body" style="height: 500px;">
                                <canvas id="trasaChart"></canvas>
                            </div>
                        </div>




                                <div class="card card-red card-outline">
                                    <div class="card-header">

                                        <div class="row align-items-end">

                                            <!-- LEFT: Listing -->
                                            <div class="col-md-4">
                                                <form name="form_search" id="form_search" method="get" action="">
                                                    <input type="hidden" name="page" value="{{ app('request')->input('page') }}">



                                                    <div class="d-flex">

                                                        <!-- LISTING -->
                                                        <div class="mr-3" style="width: 25%;">
                                                                <?php
                                                                $options = [
                                                                    1 => '1',
                                                                    15 => '15',
                                                                    50 => '50',
                                                                    100 => '100',
                                                                    200 => '200',
                                                                    'a' => __('global.all'),
                                                                ];
                                                                ?>

                                                            <label class="control-label mb-1">{{ __('global.listing') }}</label>
                                                            <select name="listing"
                                                                    class="form-control form-control-sm"
                                                                    onchange="changeListingAndSubmit(this.form)">
                                                                @foreach($options as $value => $label)
                                                                    <option value="{{ $value }}"
                                                                        {{ $listing == $value ? 'selected' : '' }}>
                                                                        {{ $label }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        <!-- NEW DROPDOWN -->
                                                        <div  class="mr-3" style="width: 25%;">
                                                            <label class="control-label mb-1">{{ __('projects.edit-points.search_objects') }}</label>
                                                            <select name="objects"
                                                                    class="form-control form-control-sm"
                                                                    onchange="this.form.submit()">

                                                                <option value="">--</option>

                                                                <option value="1" {{ request('objects') == '1' ? 'selected' : '' }}>
                                                                    {{ __('projects.edit-points.search_objects_list') }}
                                                                </option>


                                                            </select>
                                                        </div>

                                                        <div  class="mr-3" style="width: 25%;">
                                                            <label class="control-label mb-1">{{ __('projects.edit-points.search_angle') }}</label>
                                                            <select name="angle"
                                                                    class="form-control form-control-sm"
                                                                    onchange="this.form.submit()">

                                                                <option value="">--</option>

                                                                <option value="1" {{ request('angle') == '1' ? 'selected' : '' }}>
                                                                    {{ __('projects.edit-points.search_angle_list') }}
                                                                </option>


                                                            </select>
                                                        </div>

                                                        <div  class="mr-3" style="width: 25%;">
                                                            <label class="control-label mb-1">{{ __('projects.edit-points.search_endpoints') }}</label>
                                                            <select name="endpoints"
                                                                    class="form-control form-control-sm"
                                                                    onchange="this.form.submit()">

                                                                <option value="">--</option>

                                                                <option value="1" {{ request('endpoints') == '1' ? 'selected' : '' }}>
                                                                    {{ __('projects.edit-points.search_endpoints_list') }}
                                                                </option>


                                                            </select>
                                                        </div>

                                                    </div>


                                                </form>
                                            </div>


                                            <!-- RIGHT: Upload + Import + Delete -->
                                            <div class="col-md-8">
                                                <form name="form_import" id="form_import" method="POST" action="{{ $url_import_points }}" enctype="multipart/form-data">
                                                    @csrf

                                                    <input type="hidden" name="page" value="{{ app('request')->input('page') }}">
                                                    <input type="hidden" name="url_return" value="{{ $url_return_points }}">
                                                    <input type="hidden" name="query" value="{{ $query }}">

                                                    <div class="d-flex justify-content-end align-items-end">

                                                        <!-- FILE -->
                                                        <div class="mr-3">
                                                            <label class="mb-1">{{ __('projects.edit-points.import_excel') }}</label>
                                                            <div class="custom-file">
                                                                <input type="file" class="custom-file-input" name="exel" id="exel"
                                                                       onchange="checkImportFile(this,
                                                                               '{{ __('projects.edit-points.import_error') }}',
                                                                               '{{ __('projects.edit-points.import_error_notification') }}',
                                                                               '{{ __('projects.edit-points.import_error_big_file') }}',
                                                                               5
                                                                           )"
                                                                >
                                                                <label class="custom-file-label">Choose file</label>
                                                            </div>
                                                        </div>


                                                        <!-- IMPORT BUTTON -->
                                                        <div class="mr-2">
                                                            <button type="submit"
                                                                    id="importBtn"
                                                                    class="btn btn-success"
                                                                    disabled>{{ __('projects.edit-points.import') }}</button>
                                                        </div>

                                                        @if ($checkImportPoints)
                                                        <!-- DELETE BUTTON -->
                                                        <div>
                                                            <a href="#" class="btn btn-danger modal_warning"
                                                               data-toggle="modal"
                                                               data-target="#ModalWarning"

                                                               data-title="{{__('projects.edit-points.delete_warnings')}}"
                                                               data-url="{{$url_delete_imported_points.'/'.$id.'?'.$query }}"

                                                               data-content_l="{{__('projects.edit-points.delete_warnings_des')}}, "
                                                               data-content_b=" "
                                                               data-content_sub_l="{{__('projects.edit-points.delete_warnings_des_')}}"
                                                               data-content_sub_b=""

                                                               data-query="{{$query}}"
                                                               data-url_return="{{$url_edit_points.'/'.$id}}"
                                                               data-success="{{__('global.delete_success')}}"
                                                               data-error="{{__('global.delete_error')}}"

                                                               data-method="DELETE"

                                                               title="{{__('projects.edit-points.delete_imported_points')}}">
                                                                <i class="fa fa-trash"></i>
                                                            </a>
                                                        </div>
                                                        @endif

                                                    </div>


                                                </form>
                                            </div>

                                        </div>


                                    </div>

                                    <div class="card-body scrollmenu">
                                        @include('flash::message')
                                        @if(count($trasa) > 0)
                                                <?php
                                                $order = request()->query('order');
                                                $sort = (request()->query('sort') == 'asc') ? 'desc' : 'asc';
                                                ?>
                                            <div class="dataTables_wrapper dt-bootstrap4">

                                                <!-- Page =============================================================================================== -->
                                                <div class="row">
                                                    <div class="col-sm-7 col-md-6  col-lg-5 col-xl-4">
                                                        {{__('global.show_from')}}
                                                        <strong> <span
                                                                class="badge badge-warning">{{ $trasa->firstItem() }}</span></strong>
                                                        {{__('global.to')}}
                                                        <strong> <span
                                                                class="badge badge-warning">{{$trasa->lastItem() }}</span></strong>
                                                        ({{__('global.sum')}}
                                                        <strong> <span
                                                                class="badge badge-danger">{{ $trasa->total() }}</span></strong>
                                                        {{__('global.records')}})
                                                    </div>
                                                </div>
                                                <!-- Page end =============================================================================================== -->


                                                <div class="row">
                                                    <div class="col-sm-12">

                                                        <table id="example2" class="table_grid">
                                                            <thead>
                                                            <tr>
                                                                {{-- ========================================================================--}}
                                                                    <?php
                                                                    $column_name = 'id';
                                                                    $column_desc = __('projects.edit-points.id');
                                                                    $column_desc_long = __('projects.edit-points.id');
                                                                    $query_sort = request()->query('sort');
                                                                    $style_acs_desc = match (true) {
                                                                        $query_sort == 'asc' && $order == $column_name => 'asc',
                                                                        $query_sort == 'desc' && $order == $column_name => 'desc',
                                                                        $query_sort == '' => 'desc',
                                                                        default => $style_acs_desc = '',
                                                                    };
                                                                    ?>
                                                                <th class="sortable {{$style_acs_desc}}"
                                                                    style="white-space: nowrap; width: 1px;"
                                                                    onclick="orderBy('id','{{$sort}}')" title="{{$column_desc_long}}">{{$column_desc}}&nbsp;&nbsp;&nbsp;&nbsp;
                                                                </th>
                                                                {{-- ========================================================================--}}
                                                                    <?php
                                                                    $column_name = 'stac_t';
                                                                    $column_desc = __('projects.edit-points.stacionaza');
                                                                    $column_desc_long = __('projects.edit-points.stacionaza');
                                                                    $query_sort = request()->query('sort');
                                                                    $style_acs_desc = match (true) {
                                                                        $query_sort == 'asc' && $order == $column_name => 'asc',
                                                                        $query_sort == 'desc' && $order == $column_name => 'desc',
                                                                        default => $style_acs_desc = '',
                                                                    };
                                                                    ?>
                                                                <th class="sortable {{$style_acs_desc}}"
                                                                    style="white-space: nowrap; width: 1px;"
                                                                    onclick="orderBy('{{$column_name}}','{{$sort}}')" title="{{$column_desc_long}}">{{$column_desc}}
                                                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                                                </th>
                                                                {{-- ========================================================================--}}

                                                                    <?php
                                                                    $column_name = 'kota_t';
                                                                    $column_desc = __('projects.edit-points.kota');
                                                                    $column_desc_long = __('projects.edit-points.kota');
                                                                    $query_sort = request()->query('sort');
                                                                    $style_acs_desc = match (true) {
                                                                        $query_sort == 'asc' && $order == $column_name => 'asc',
                                                                        $query_sort == 'desc' && $order == $column_name => 'desc',
                                                                        default => $style_acs_desc = '',
                                                                    };
                                                                    ?>
                                                                <th class="sortable {{$style_acs_desc}}"
                                                                    style="white-space: nowrap; width: 1px;"
                                                                    onclick="orderBy('{{$column_name}}','{{$sort}}')" title="{{$column_desc_long}}">{{$column_desc}}
                                                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                                                </th>
                                                                {{-- ========================================================================--}}
                                                                    <?php
                                                                    $column_name = 'agol_tr';
                                                                    $column_desc = __('projects.edit-points.agol');
                                                                    $column_desc_long = __('projects.edit-points.agol');
                                                                    $query_sort = request()->query('sort');
                                                                    $style_acs_desc = match (true) {
                                                                        $query_sort == 'asc' && $order == $column_name => 'asc',
                                                                        $query_sort == 'desc' && $order == $column_name => 'desc',
                                                                        default => $style_acs_desc = '',
                                                                    };
                                                                    ?>
                                                                <th class="sortable {{$style_acs_desc}}"
                                                                    style="white-space: nowrap; width: 1px;"
                                                                    onclick="orderBy('{{$column_name}}','{{$sort}}')" title="{{$column_desc_long}}">{{$column_desc}}
                                                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                                                </th>
                                                                {{-- ========================================================================--}}
                                                                    <?php
                                                                    $column_name = 'id_tower';
                                                                    $column_desc = __('projects.edit-points.element');
                                                                    $column_desc_long = __('projects.edit-points.element');
                                                                    $query_sort = request()->query('sort');
                                                                    $style_acs_desc = match (true) {
                                                                        $query_sort == 'asc' && $order == $column_name => 'asc',
                                                                        $query_sort == 'desc' && $order == $column_name => 'desc',
                                                                        default => $style_acs_desc = '',
                                                                    };
                                                                    ?>
                                                                <th class="sortable {{$style_acs_desc}}"
                                                                    style=""
                                                                    onclick="orderBy('{{$column_name}}','{{$sort}}')" title="{{$column_desc_long}}">{{$column_desc}}
                                                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                                                </th>
                                                                {{-- ========================================================================--}}
                                                                    <?php
                                                                    $column_name = 'id_insulator1';
                                                                    $column_desc = __('projects.edit-points.insulator1_short');
                                                                    $column_desc_long = __('projects.edit-points.insulator1_des');
                                                                    $query_sort = request()->query('sort');
                                                                    $style_acs_desc = match (true) {
                                                                        $query_sort == 'asc' && $order == $column_name => 'asc',
                                                                        $query_sort == 'desc' && $order == $column_name => 'desc',
                                                                        default => $style_acs_desc = '',
                                                                    };
                                                                    ?>
                                                                <th class="sortable {{$style_acs_desc}}"
                                                                    onclick="orderBy('{{$column_name}}','{{$sort}}')" title="{{$column_desc_long}}">{{$column_desc}}
                                                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                                                </th>
                                                                {{-- ========================================================================--}}
                                                                    <?php
                                                                    $column_name = 'id_insulator2';
                                                                    $column_desc = __('projects.edit-points.insulator2_short');
                                                                    $column_desc_long = __('projects.edit-points.insulator2_des');
                                                                    $query_sort = request()->query('sort');
                                                                    $style_acs_desc = match (true) {
                                                                        $query_sort == 'asc' && $order == $column_name => 'asc',
                                                                        $query_sort == 'desc' && $order == $column_name => 'desc',
                                                                        default => $style_acs_desc = '',
                                                                    };
                                                                    ?>
                                                                <th class="sortable {{$style_acs_desc}}"
                                                                    onclick="orderBy('{{$column_name}}','{{$sort}}')" title="{{$column_desc_long}}">{{$column_desc}}
                                                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                                                </th>
                                                                {{-- ========================================================================--}}
                                                                    <?php
                                                                    $column_name = 'nap_pro';
                                                                    $column_desc = __('projects.edit-points.nap_pro_short');
                                                                    $column_desc_long = __('projects.edit-points.nap_pro_des');
                                                                    $query_sort = request()->query('sort');
                                                                    $style_acs_desc = match (true) {
                                                                        $query_sort == 'asc' && $order == $column_name => 'asc',
                                                                        $query_sort == 'desc' && $order == $column_name => 'desc',
                                                                        default => $style_acs_desc = '',
                                                                    };
                                                                    ?>
                                                                <th class="sortable {{$style_acs_desc}}"
                                                                    onclick="orderBy('{{$column_name}}','{{$sort}}')" title="{{$column_desc_long}}">{{$column_desc}}
                                                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                                                </th>
                                                                {{-- ========================================================================--}}
                                                                    <?php
                                                                    $column_name = 'nap_zaj';
                                                                    $column_desc = __('projects.edit-points.nap_zaj_short');
                                                                    $column_desc_long = __('projects.edit-points.nap_zaj_des');
                                                                    $query_sort = request()->query('sort');
                                                                    $style_acs_desc = match (true) {
                                                                        $query_sort == 'asc' && $order == $column_name => 'asc',
                                                                        $query_sort == 'desc' && $order == $column_name => 'desc',
                                                                        default => $style_acs_desc = '',
                                                                    };
                                                                    ?>
                                                                <th class="sortable {{$style_acs_desc}}"
                                                                    onclick="orderBy('{{$column_name}}','{{$sort}}')" title="{{$column_desc_long}}">{{$column_desc}}
                                                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                                                </th>
                                                                {{-- ========================================================================--}}
                                                                    <?php
                                                                    $column_name = 'nap_zaj2';
                                                                    $column_desc = __('projects.edit-points.nap_zaj2_short');
                                                                    $column_desc_long = __('projects.edit-points.nap_zaj2_des');
                                                                    $query_sort = request()->query('sort');
                                                                    $style_acs_desc = match (true) {
                                                                        $query_sort == 'asc' && $order == $column_name => 'asc',
                                                                        $query_sort == 'desc' && $order == $column_name => 'desc',
                                                                        default => $style_acs_desc = '',
                                                                    };
                                                                    ?>
                                                                <th class="sortable {{$style_acs_desc}}"
                                                                    onclick="orderBy('{{$column_name}}','{{$sort}}')" title="{{$column_desc_long}}">{{$column_desc}}
                                                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                                                </th>
                                                                {{-- ========================================================================--}}
                                                                    <?php
                                                                    $column_name = 'kndt';
                                                                    $column_desc = __('projects.edit-points.kndt');
                                                                    $column_desc_long = __('projects.edit-points.kndt_des');
                                                                    $query_sort = request()->query('sort');
                                                                    $style_acs_desc = match (true) {
                                                                        $query_sort == 'asc' && $order == $column_name => 'asc',
                                                                        $query_sort == 'desc' && $order == $column_name => 'desc',
                                                                        default => $style_acs_desc = '',
                                                                    };
                                                                    ?>
                                                                <th class="sortable {{$style_acs_desc}}"
                                                                    onclick="orderBy('{{$column_name}}','{{$sort}}')" title="{{$column_desc_long}}">{{$column_desc}}
                                                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                                                </th>
                                                                {{-- ========================================================================--}}
                                                                    <?php
                                                                    $column_name = 'kidt';
                                                                    $column_desc = __('projects.edit-points.kidt');
                                                                    $column_desc_long = __('projects.edit-points.kidt_des');
                                                                    $query_sort = request()->query('sort');
                                                                    $style_acs_desc = match (true) {
                                                                        $query_sort == 'asc' && $order == $column_name => 'asc',
                                                                        $query_sort == 'desc' && $order == $column_name => 'desc',
                                                                        default => $style_acs_desc = '',
                                                                    };
                                                                    ?>
                                                                <th class="sortable {{$style_acs_desc}}"
                                                                    onclick="orderBy('{{$column_name}}','{{$sort}}')" title="{{$column_desc_long}}">{{$column_desc}}
                                                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                                                </th>
                                                                {{-- ========================================================================--}}
                                                                    <?php
                                                                    $column_name = 'priv';
                                                                    $column_desc = __('projects.edit-points.priv_short');
                                                                    $column_desc_long = __('projects.edit-points.priv_des');
                                                                    $query_sort = request()->query('sort');
                                                                    $style_acs_desc = match (true) {
                                                                        $query_sort == 'asc' && $order == $column_name => 'asc',
                                                                        $query_sort == 'desc' && $order == $column_name => 'desc',
                                                                        default => $style_acs_desc = '',
                                                                    };
                                                                    ?>
                                                                <th class="sortable {{$style_acs_desc}}"
                                                                    onclick="orderBy('{{$column_name}}','{{$sort}}')" title="{{$column_desc_long}}">{{$column_desc}}
                                                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                                                </th>
                                                                {{-- ========================================================================--}}
                                                                    <?php
                                                                    $column_name = 'imported';
                                                                    $column_desc = __('projects.edit-points.imported');
                                                                    $column_desc_long = __('projects.edit-points.imported');
                                                                    $query_sort = request()->query('sort');
                                                                    $style_acs_desc = match (true) {
                                                                        $query_sort == 'asc' && $order == $column_name => 'asc',
                                                                        $query_sort == 'desc' && $order == $column_name => 'desc',
                                                                        default => $style_acs_desc = '',
                                                                    };
                                                                    ?>
                                                                <th class="sortable {{$style_acs_desc}}"
                                                                    onclick="orderBy('{{$column_name}}','{{$sort}}')" title="{{$column_desc_long}}">{{$column_desc}}
                                                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                                                </th>
                                                                {{-- ========================================================================--}}
                                                                <th style="white-space: nowrap; width: 1px;" class="source-cell"></th>
                                                                {{-- ========================================================================--}}
                                                            </tr>
                                                            </thead>


                                                            <tbody>
                                                            @foreach($trasa as $trasa_)
                                                                    <?php


                                                                    $id = $trasa_->id ?? '';
                                                                    $stac_t = $trasa_->stac_t ?? '';
                                                                    $kota_t = $trasa_->kota_t ?? '';

                                                                    $agol_tr = $trasa_->agol_tr ?? '';
                                                                    $nap_pro = $trasa_->nap_pro ?? '';
                                                                    $nap_zaj = $trasa_->nap_zaj ?? '';
                                                                    $nap_zaj2 = $trasa_->nap_zaj2 ?? '';
                                                                    $kndt = $trasa_->kndt ?? '';
                                                                    $kidt= $trasa_->kidt ?? '';
                                                                    $priv= $trasa_->priv ?? '';
                                                                    $imported = $trasa_->imported  ?? '';

                                                                    $id_tower = $trasa_->tower->id_tower ?? '';
                                                                    $tower_tip = $trasa_->tower->type ?? '';


                                                                    $id_trafo = $trasa_->id_trafo ?? '';
                                                                    $ime = $trasa_->trafo->ime ?? '';

                                                                    $id_insulator1 = $trasa_->insulator1->id_insulator1 ?? '';
                                                                    $insulator1_tip = $trasa_->insulator1->type ?? '';
                                                                    $insulator1_napon = $trasa_->insulator1->voltage ?? '';

                                                                    $id_insulator2 = $trasa_->insulator2->id_insulator2 ?? '';
                                                                    $insulator2_tip = $trasa_->insulator2->type ?? '';
                                                                    $insulator2_napon = $trasa_->insulator2->voltage ?? '';



                                                                    $idTrafo = $trasa_->id_trafo ?? null;

                                                                    if ($idTrafo) {

                                                                        $value = optional($trasa_->trafo)->ime.' ('.__('projects.edit-points.trafo').')';

                                                                    } else {

                                                                        $tower = $trasa_->tower;

                                                                        if ($tower) {
                                                                            $value = '
                                                                                <a href="javascript:void(0)"
                                                                                   onclick="getContentID(\''.$url_show_tower.'/'.optional($tower)->id.'\',\'ModalShow\',\''.__('projects.edit-points.tower').'\')">
                                                                                    '.(optional($tower)->name ?? '').'
                                                                                </a>
                                                                            ';
                                                                        } else {
                                                                            $value = '';
                                                                        }
                                                                    }
                                                                    ?>





                                                                <tr  @if(in_array($id, $firstTwoIds)) style="background-color:#ffe187 " @endif>

                                                                    <td>{{ $id }}</td>
                                                                    <td>{{ $stac_t }}</td>
                                                                    <td>{{ $kota_t }}</td>
                                                                    <td>{{ $agol_tr }}</td>
                                                                    <td>{!!   $value !!}</td>
{{--                                                                    <td>{{ $ime }}</td>--}}
                                                                    <td>{{ $insulator1_tip }}</td>
                                                                    <td>{{ $insulator2_tip }}</td>
                                                                    <td>{{ $nap_pro }}</td>
                                                                    <td>{{ $nap_zaj }}</td>
                                                                    <td>{{ $nap_zaj2 }}</td>
                                                                    <td>{{ $kndt }}</td>
                                                                    <td>{{ $kidt }}</td>
                                                                    <td>{{ $priv }}</td>
                                                                    <td>{{ $imported }}</td>
                                                                    <td  class="source-cell">
                                                                        <div class="btn-group btn-group-sm">





                                                                            <a href="{{ $url_edit_point.'/'.$trasa_->id . ($query ? '?'.$query : '') }}"
                                                                               class="btn btn-success">
                                                                                <i class="fa fa-edit" title="{{ __('global.edit_hint') }}"></i>
                                                                            </a>
                                                                                @if(!in_array($id, $firstTwoIds))
                                                                                <a href="#"
                                                                                   class="btn btn-danger modal_warning"
                                                                                   data-toggle="modal"
                                                                                   data-target="#ModalWarning"

                                                                                   data-title="{{__('global.delete_record')}}"
                                                                                   data-url="{{$url_delete_points.'/'.$id.'?'.$query }}"

                                                                                   data-content_l="id: {{$id}}, "
                                                                                   data-content_b="{{ $stac_t}}, "
                                                                                   data-content_sub_l="{{ $kota_t}}"
                                                                                   data-content_sub_b=""

                                                                                   data-query="{{$query}}"
                                                                                   data-url_return="{{$url_return_points}}"
                                                                                   data-success="{{__('global.delete_success')}}"
                                                                                   data-error="{{__('global.delete_error')}}"

                                                                                   data-method="DELETE"

                                                                                   title="{{__('global.delete_hint')}}">
                                                                                    <i class="fa fa-trash"></i>
                                                                                </a>
                                                                            @endif
                                                                        </div>

                                                                    </td>
                                                                </tr>

                                                            @endforeach
                                                            </tbody>


                                                        </table>
                                                    </div>
                                                </div>

                                                <!-- Page =============================================================================================== -->

                                                <div class="row">
                                                    <div class="col-sm-6 col-md-6">
                                                        <div class="pagination pagination-sm float-right">
                                                            {{ $trasa->withQueryString()->links('pagination::bootstrap-4')  }}
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Page end =============================================================================================== -->
                                            </div>
                                        @else
                                            {{__('global.no_records')}}
                                        @endif
                                    </div>

                                </div>





                    </div>
                </div>
                </div>
        </section>

    </div>

@endsection

@section('additional_css')

    <!-- Select2 -->
    <link rel="stylesheet" href="{{ url('LTE/plugins/select2/css/select2.min.css')}}">
    <link rel="stylesheet" href="{{ url('LTE/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')}}">
    <!-- Toastr -->
    <link rel="stylesheet" href="{{ url('LTE/plugins/toastr/toastr.min.css')}}">
@endsection


<style>





</style>

<!-- Select2 -->

<script src="{{url('LTE/plugins/chart.js/Chart.min.js')}}"></script>

<!-- REQUIRED for PAN -->
<script src="https://cdn.jsdelivr.net/npm/hammerjs@2.0.8/hammer.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-zoom@0.7.7"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const input = document.getElementById('exel');

        if (input) {
            input.addEventListener('change', function () {
                let fileName = this.files[0]?.name;

                if (fileName) {
                    this.nextElementSibling.innerText = fileName;
                }
            });
        }

    });

    document.addEventListener("input", function (e) {
        if (e.target.classList.contains("only-decimal")) {

            let value = e.target.value;

            value = value.replace(/[^0-9.]/g, "");
            value = value.replace(/(\.\d{2}).+/g, '$1');

            let parts = value.split('.');

            if (parts.length > 2) {
                value = parts[0] + '.' + parts.slice(1).join('');
            }

            e.target.value = value;
        }
    });

    function changeListingAndSubmit(form) {
        let pageField = form.querySelector('input[name="page"]');

        if (pageField) {
            pageField.value = "";
        }

        form.submit();
    }

    document.addEventListener('DOMContentLoaded', function () {

        const points = @json($trasaPoints);
        const activePoint = @json($activePoint);
        const profileLines = @json($profileLines ?? []);



        console.log('PROFILE LINES:', profileLines);

        console.log(
            'GROUNDWIRE 2:',
            profileLines.map(p => ({
                x: p.x,
                groundwire: p.groundwire,
                groundwire2: p.groundwire2
            }))
        );



        const hasGroundWire = profileLines.some(
            p => p.groundwire !== null && p.groundwire !== undefined
        );

        const hasGroundWire2 = profileLines.some(
            p => p.groundwire2 !== null && p.groundwire2 !== undefined
        );

        if (!points || !points.length) return;

        const xValues = points.map(p => Number(p.x));
        const xMin = Math.min(...xValues);
        const xMax = Math.max(...xValues);

        const terrainY = points
            .map(p => Number(p.y))
            .filter(Number.isFinite);

        const towerY = points
            .map(p => Number(p.y) + Number(p.tower_vis || 0))
            .filter(Number.isFinite);

        const conductorY = profileLines
            .filter(p => p.conductor !== null && p.conductor !== undefined)
            .map(p => Number(p.conductor));

        const groundY = profileLines
            .filter(p => p.groundwire !== null && p.groundwire !== undefined)
            .map(p => Number(p.groundwire));

        const groundY2 = profileLines
            .filter(p => p.groundwire2 !== null && p.groundwire2 !== undefined)
            .map(p => Number(p.groundwire2));

        const allY = [
            ...terrainY,
            ...towerY,
            ...conductorY,
            ...groundY,
            ...groundY2
        ];

        const yMin = Math.min(...allY);
        const yMax = Math.max(...allY);
        const padY = (yMax - yMin) * 0.06 || 1;



        const STORAGE_KEY = 'trasa_zoom_xyrange_' + {{ (int)$project->id }};

        function readSavedRange() {
            try {
                const raw = localStorage.getItem(STORAGE_KEY);

                if (!raw) return null;

                const obj = JSON.parse(raw);

                if (!Number.isFinite(obj.xMin) ||
                    !Number.isFinite(obj.xMax) ||
                    !Number.isFinite(obj.yMin) ||
                    !Number.isFinite(obj.yMax)) {
                    return null;
                }

                if (obj.xMin >= obj.xMax || obj.yMin >= obj.yMax) {
                    return null;
                }

                return obj;

            } catch (e) {
                return null;
            }
        }

        function saveRange(chart) {

            const xs = chart.scales['x-axis-1']
                || chart.scales['x-axis-0'];

            const ys = chart.scales['y-axis-1']
                || chart.scales['y-axis-0'];

            if (!xs || !ys) return;

            const range = {
                xMin: xs.min,
                xMax: xs.max,
                yMin: ys.min,
                yMax: ys.max
            };

            if (!Object.values(range).every(Number.isFinite)) {
                return;
            }

            try {
                localStorage.setItem(
                    STORAGE_KEY,
                    JSON.stringify(range)
                );
            } catch (e) {
                // localStorage не е достапен
            }
        }

        function clearRange() {
            try {
                localStorage.removeItem(STORAGE_KEY);
            } catch (e) {
                // localStorage не е достапен
            }
        }

        const terrainDataset = {
            label: 'Терен',
            data: points,
            showLine: true,
            fill: false,
            borderColor: 'rgba(75,192,192,1)',
            lineTension: 0,

            pointBackgroundColor: '#c0c0c0',
            pointBorderColor: '#000',
            pointHoverBackgroundColor: '#fff',

            pointRadius: 3,
            pointHoverRadius: 4
        };

        const conductorDataset = {
            label: 'Спроводник',
            data: profileLines
                .filter(p => p.conductor !== null && p.conductor !== undefined)
                .map(p => ({
                    x: Number(p.x),
                    y: Number(p.conductor)
                })),

            showLine: true,
            fill: false,

            borderColor: '#0d6efd',
            backgroundColor: '#0d6efd',

            pointRadius: 0,
            pointHoverRadius: 0,

            borderWidth: 2,
            lineTension: 0
        };



        const conductorMinus6Dataset = {
            label: 'Спроводник -6m',
            data: profileLines
                .filter(p => p.conductor !== null && p.conductor !== undefined)
                .map(p => ({
                    x: Number(p.x),
                    y: Number(p.conductor) - 6
                })),

            showLine: true,
            fill: false,

            borderColor: '#ff9800',
            backgroundColor: '#ff9800',

            pointRadius: 0,
            pointHoverRadius: 0,

            borderWidth: 2,
            lineTension: 0
        };

        const groundwireDataset = {
            label: 'Заштитно јаже',

            data: hasGroundWire
                ? profileLines
                    .filter(p => p.groundwire !== null && p.groundwire !== undefined)
                    .map(p => ({
                        x: Number(p.x),
                        y: Number(p.groundwire)
                    }))
                : [],

            showLine: true,
            fill: false,

            borderColor: '#28a745',
            backgroundColor: '#28a745',

            pointRadius: 0,
            pointHoverRadius: 0,

            borderWidth: 2,
            lineTension: 0
        };

        const groundwire2Dataset = {
            label: 'Заштитно јаже 2',

            data: hasGroundWire2
                ? profileLines
                    .filter(p =>
                        p.groundwire2 !== null &&
                        p.groundwire2 !== undefined
                    )
                    .map(p => ({
                        x: Number(p.x),
                        y: Number(p.groundwire2)
                    }))
                : [],

            showLine: true,
            fill: false,

            borderColor: '#dc3545',
            backgroundColor: '#dc3545',

            pointRadius: 0,
            pointHoverRadius: 0,
            borderWidth: 2,
            lineTension: 0
        };

        let activeDataset = null;

        if (activePoint) {
            activeDataset = {
                label: 'Селектирана точка',
                data: [{
                    x: Number(activePoint.x),
                    y: Number(activePoint.y),
                    id: activePoint.id,
                    url: activePoint.url
                }],
                showLine: false,
                borderColor: 'rgba(220,53,69,1)',
                backgroundColor: 'rgba(220,53,69,1)',
                pointBackgroundColor: 'rgba(220,53,69,1)',
                pointBorderColor: 'rgba(220,53,69,1)',
                pointRadius: 9,
                pointHoverRadius: 11
            };
        }

        const towerPlugin = {
            afterDatasetsDraw(chart) {
                const ctx = chart.chart.ctx;
                const xScale = chart.scales['x-axis-1'] || chart.scales['x-axis-0'];
                const yScale = chart.scales['y-axis-1'] || chart.scales['y-axis-0'];

                const chartArea = chart.chartArea;
                const ds = chart.data.datasets[0];

                if (!ds || !ds.data || !xScale || !yScale || !chartArea) return;

                chart._towerHitZones = [];

                const hoverIndex = chart._hoverTowerIndex ?? null;

                ctx.save();

                // IMPORTANT: не дозволува цртање надвор од графикот
                ctx.beginPath();
                ctx.rect(
                    chartArea.left - 1,
                    chartArea.top,
                    (chartArea.right - chartArea.left) + 6,
                    chartArea.bottom - chartArea.top
                );
                ctx.clip();

                ds.data.forEach((p, i) => {
                    const vis = Number(p.tower_vis || 0);

                    if (!vis || vis <= 0) return;

                    const xPix = xScale.getPixelForValue(Number(p.x));

                    // ако столбот е надвор од видливата област, не го цртај
                    if (xPix < chartArea.left - 4 || xPix > chartArea.right + 4) return;

                    const yBottomVal = Number(p.y);
                    const yTopVal = Number(p.y) + vis;

                    const yBottomPix = yScale.getPixelForValue(yBottomVal) - 3;
                    const yTopPix = yScale.getPixelForValue(yTopVal) - 3;

                    const agol = Number(p.agol_tr || 0);
                    const isTrafo = !!p.is_trafo;
                    const isHover = (i === hoverIndex);

                    ctx.strokeStyle = isHover
                        ? '#0d6efd'
                        : (isTrafo ? '#6f42c1' : (agol > 0 ? '#dc3545' : '#888'));

                    ctx.lineWidth = isHover ? 5 : (agol > 0 ? 3 : 2);

                    ctx.beginPath();
                    ctx.moveTo(xPix, yBottomPix);
                    ctx.lineTo(xPix, yTopPix);
                    ctx.stroke();

                    ctx.beginPath();
                    ctx.moveTo(xPix - 6, yTopPix);
                    ctx.lineTo(xPix + 6, yTopPix);
                    ctx.stroke();

                    const padX = 10;
                    const top = Math.min(yTopPix, yBottomPix);
                    const height = Math.abs(yBottomPix - yTopPix);

                    chart._towerHitZones.push({
                        index: i,
                        left: xPix - padX,
                        right: xPix + padX,
                        top: top,
                        bottom: top + height,
                        tower_url: p.tower_url || null,
                        tower_title: p.tower_title || 'Tower'
                    });
                });

                ctx.restore();
            }
        };

        const canvas = document.getElementById('trasaChart');
        const ctx = canvas.getContext('2d');

        const saved = readSavedRange();

        let startXMin = saved
            ? Math.max(xMin, saved.xMin)
            : xMin;

        let startXMax = saved
            ? Math.min(xMax, saved.xMax)
            : xMax;

        let startYMin = saved
            ? Math.max(yMin - padY, saved.yMin)
            : yMin - padY;

        let startYMax = saved
            ? Math.min(yMax + padY, saved.yMax)
            : yMax + padY;

        if (startXMin >= startXMax) {
            startXMin = xMin;
            startXMax = xMax;
        }

        if (startYMin >= startYMax) {
            startYMin = yMin - padY;
            startYMax = yMax + padY;
        }

        const datasets = [
            terrainDataset,
            conductorDataset,
            conductorMinus6Dataset
        ];

        if (hasGroundWire) {
            datasets.push(groundwireDataset);
        }

        if (hasGroundWire2) {
            datasets.push(groundwire2Dataset);
        }

        if (activeDataset) {
            datasets.push(activeDataset);
        }

        window.trasaChart = new Chart(ctx, {
            type: 'scatter',
            plugins: [towerPlugin],
            data: {
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,

                hover: {
                    onHover: function (e, elements) {
                        const chart = window.trasaChart;

                        if (!chart) return;

                        let overTowerIndex = null;

                        const zones = chart._towerHitZones || [];

                        if (zones.length) {
                            const rect = chart.canvas.getBoundingClientRect();
                            const mx = e.clientX - rect.left;
                            const my = e.clientY - rect.top;

                            const hit = zones.find(z =>
                                mx >= z.left && mx <= z.right &&
                                my >= z.top && my <= z.bottom
                            );

                            if (hit) {
                                overTowerIndex = hit.index;
                            }
                        }

                        if (chart._hoverTowerIndex !== overTowerIndex) {
                            chart._hoverTowerIndex = overTowerIndex;
                            chart.update(0);
                        }

                        const overPoint = elements && elements.length;

                        e.target.style.cursor = (overPoint || overTowerIndex !== null)
                            ? 'pointer'
                            : 'default';
                    }
                },

                onClick: function (evt, activeElements) {
                    const chart = this;

                    const zones = chart._towerHitZones || [];

                    if (zones.length) {
                        const rect = chart.canvas.getBoundingClientRect();
                        const mx = evt.clientX - rect.left;
                        const my = evt.clientY - rect.top;

                        const hit = zones.find(z =>
                            mx >= z.left && mx <= z.right &&
                            my >= z.top && my <= z.bottom
                        );

                        if (hit && hit.tower_url) {
                            if (typeof getContentID === 'function') {
                                getContentID(hit.tower_url, 'ModalShow', hit.tower_title);
                            } else {
                                window.location.href = hit.tower_url;
                            }

                            return;
                        }
                    }

                    if (!activeElements || !activeElements.length) return;

                    const el = activeElements[0];
                    const datasetIndex = el._datasetIndex;
                    const index = el._index;

                    const p = chart.data.datasets[datasetIndex].data[index];

                    if (p && p.url) {
                        window.location.href = p.url;
                    }
                },

                pan: {
                    enabled: true,
                    mode: 'xy',

                    rangeMin: {
                        x: xMin,
                        y: yMin - padY
                    },

                    rangeMax: {
                        x: xMax,
                        y: yMax + padY
                    },

                    onPanComplete: function ({chart}) {
                        saveRange(chart);
                    }
                },

                zoom: {
                    enabled: false
                },

                scales: {
                    xAxes: [{
                        type: 'linear',

                        ticks: {
                            min: startXMin,
                            max: startXMax,
                            autoSkip: false,

                            callback: function (value) {
                                return Number(value)
                                    .toFixed(2)
                                    .replace(/\.00$/, '');
                            }
                        },

                        scaleLabel: {
                            display: true,
                            labelString: 'stac_t'
                        }
                    }],

                    yAxes: [{
                        type: 'linear',

                        ticks: {
                            min: startYMin,
                            max: startYMax
                        },

                        scaleLabel: {
                            display: true,
                            labelString: 'kota_t'
                        }
                    }]
                },

                tooltips: {
                    callbacks: {
                        label: function (tooltipItem, data) {
                            const p = data.datasets[tooltipItem.datasetIndex].data[tooltipItem.index];

                            const label = data.datasets[tooltipItem.datasetIndex].label || '';

                            if (label === 'Спроводник') {
                                return 'Спроводник, stac_t: ' +
                                    Number(p.x).toFixed(2) +
                                    ', kota: ' +
                                    Number(p.y).toFixed(2);
                            }

                            if (label === 'Заштитно јаже') {
                                return 'Заштитно јаже, stac_t: ' +
                                    Number(p.x).toFixed(2) +
                                    ', kota: ' +
                                    Number(p.y).toFixed(2);
                            }

                            if (label === 'Заштитно јаже 2') {
                                return 'Заштитно јаже 2, stac_t: ' +
                                    Number(p.x).toFixed(2) +
                                    ', kota: ' +
                                    Number(p.y).toFixed(2);
                            }

                            const ag = (p.agol_tr !== undefined) ? Number(p.agol_tr) : null;

                            return 'ID: ' + (p.id ?? '-') +
                                ', stac_t: ' + Number(p.x).toFixed(2) +
                                ', kota_t: ' + Number(p.y).toFixed(2) +
                                (ag !== null ? (', agol: ' + ag) : '');
                        }
                    }
                }
            }
        });

        function zoomAxis(scale, pixel, factor, minLimit, maxLimit) {

            const currentMin = scale.min;
            const currentMax = scale.max;

            const currentRange = currentMax - currentMin;
            const fullRange = maxLimit - minLimit;

            if (currentRange <= 0 || fullRange <= 0) return;

            const center = scale.getValueForPixel(pixel);

            const minRange = Math.min(0.5, fullRange);

            const newRange = Math.max(
                minRange,
                Math.min(fullRange, currentRange * factor)
            );

            const ratio = (center - currentMin) / currentRange;

            let newMin = center - newRange * ratio;
            let newMax = newMin + newRange;

            if (newMin < minLimit) {
                newMin = minLimit;
                newMax = newMin + newRange;
            }

            if (newMax > maxLimit) {
                newMax = maxLimit;
                newMin = newMax - newRange;
            }

            scale.options.ticks.min = newMin;
            scale.options.ticks.max = newMax;
        }


        canvas.addEventListener('wheel', function (e) {

            const chart = window.trasaChart;

            if (!chart) return;

            const xs = chart.scales['x-axis-1']
                || chart.scales['x-axis-0'];

            const ys = chart.scales['y-axis-1']
                || chart.scales['y-axis-0'];

            if (!xs || !ys) return;

            const rect = canvas.getBoundingClientRect();

            const mouseX = (e.clientX - rect.left)
                * chart.width / rect.width;

            const mouseY = (e.clientY - rect.top)
                * chart.height / rect.height;

            const area = chart.chartArea;

            if (
                mouseX < area.left ||
                mouseX > area.right ||
                mouseY < area.top ||
                mouseY > area.bottom
            ) {
                return;
            }

            e.preventDefault();

            if (e.deltaY === 0) return;

            const factor = e.deltaY < 0 ? 0.90 : 1 / 0.90;

            if (e.ctrlKey) {

                // Zoom X и Y

                zoomAxis(
                    xs, mouseX, factor,
                    xMin, xMax
                );

                zoomAxis(
                    ys, mouseY, factor,
                    yMin - padY, yMax + padY
                );

            } else if (e.shiftKey) {

                // Zoom само Y

                zoomAxis(
                    ys, mouseY, factor,
                    yMin - padY, yMax + padY
                );

            } else {

                // Zoom само X

                zoomAxis(
                    xs, mouseX, factor,
                    xMin, xMax
                );
            }

            chart.update(0);

            saveRange(chart);

        }, { passive: false });

        // RESET ZOOM
        canvas.addEventListener('dblclick', function (e) {

            e.preventDefault();

            const chart = window.trasaChart;

            if (!chart) return;

            // Reset X
            chart.options.scales.xAxes[0].ticks.min = xMin;
            chart.options.scales.xAxes[0].ticks.max = xMax;

            // Reset Y
            chart.options.scales.yAxes[0].ticks.min = yMin - padY;
            chart.options.scales.yAxes[0].ticks.max = yMax + padY;

            clearRange();

            chart.update(0);
        });

    });
</script>






