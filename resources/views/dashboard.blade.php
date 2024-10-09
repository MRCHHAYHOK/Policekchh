<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ទំព័រដើម</title>
    {{-- @extends('layouts.master') --}}
@extends('layouts.adminlte')

</head>

<body class="sidebar-mini layout-fixed" style="height: auto;">
    <div class="wrapper">

    @include('layouts.header')
    @include('layouts.sidebar')
   
    <div class="content-wrapper" style="min-height: 185px;">
    {{-- <div class="content-header">
    <div class="container-fluid">
    <div class="row mb-2">
    <div class="col-sm-6">
    <h1 class="m-0">Dashboard</h1>
    </div>
    <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="/">Home</a></li>
    <li class="breadcrumb-item active">Dashboard v1</li>
    </ol>
    </div>
    </div>
    </div>
    </div>
     --}}
    
    <section class="content"><br>
    <div class="container-fluid">
    
    <div class="row">
    <div class="col-lg-3 col-6">
    
    <div class="small-box bg-info">
    <div class="inner">
    <h3>150</h3>
    <pb>ប្រចាំខែ</p>
    </div>
    <div class="icon">
    <i class="ion ion-bag"></i>
    </div>
    <a href="#" class="small-box-footer">មើលលម្អិត <i class="fas fa-arrow-circle-right"></i></a>
    </div>
    </div>
    
    <div class="col-lg-3 col-6">
    
    <div class="small-box bg-success">
    <div class="inner">
    <h3>53<sup style="font-size: 20px">%</sup></h3>
    <p>ប្រចាំឆ្នាំ</p>
    </div>
    <div class="icon">
    <i class="ion ion-stats-bars"></i>
    </div>
    <a href="#" class="small-box-footer">មើលលម្អិត <i class="fas fa-arrow-circle-right"></i></a>
    </div>
    </div>
    
    <div class="col-lg-3 col-6">
    
    <div class="small-box bg-dark">
    <div class="inner">
    <h3>44</h3>
    <p>ស្ថាប័ន្ថ</p>
    </div>
    <div class="icon">
    <i class="ion ion-person-add"></i>
    </div>
    <a href="#" class="small-box-footer">មើលលម្អិត <i class="fas fa-arrow-circle-right"></i></a>
    </div>
    </div>
    
    <div class="col-lg-3 col-6">
    
    <div class="small-box bg-danger">
    <div class="inner">
    <h3>65</h3>
    <p>សរុបផែនគ្រប់គ្រងធនធានមនុស្ស</p>
    </div>
    <div class="icon">
    <i class="ion ion-pie-graph"></i>
    </div>
    <a href="#" class="small-box-footer">មើលលម្អិត <i class="fas fa-arrow-circle-right"></i></a>
    </div>
    </div>
    
    </div>
    
    
    </div>

    </div>
    
    </section>
    
    </div>
    
    </div>
    
    </div>
    
  @include('layouts.footer')
   
    
    
</html>

{{-- @include('layouts.header') --}}
<!-- <div class="container"><br>

    <u class="tab">
        <li>
          <a href="#">
            <div class="icon">
                <div class="con_img">
                    <img src="/images/1.png" alt="">
                </div>
            </div>
            <div class="text">
              <span data-text="Home">Home</span>
            </div>
          </a>
        </li>
        <li>
          <a href="#">
            <div class="icon">
                <div class="con_img">
                    <img src="/images/2.png" alt="">
                </div>
            </div>
            <div class="text">
              <span data-text="Profile">Profile</span>
            </div>
          </a>
        </li>
        <li>
          <a href="#">
            <div class="icon">
                <div class="con_img">
                    <img src="/images/3.png" alt="">
                </div>
            </div>
            <div class="text">
              <span data-text="Photos">Photos</span>
            </div>
          </a>
        </li>
        <li>
          <a href="#">
            <div class="icon">
                <div class="con_img">
                    <img src="/images/4.png" alt="">

                </div>
            </div>
            <div class="text">
              <span data-text="Videos">Videos</span>
            </div>
          </a>
        </li>
        <li>
          <a href="#">
            <div class="icon">
                <div class="con_img">
                    <img src="/images/5.png" alt="">
                </div>
            </div>
            <div class="text">
              <span data-text="Settings">Settings</span>
            </div>
          </a>
        </li>
      </u>
</div> -->

<!-- <div class="container"><br><br>
    <div class="row">
        <div class="col-3 ">
            <div class="card-wrap">
                <div class="card-header one">
                    <div class="con_img">
                        <img src="/images/1.png" alt="">
                    </div>
                </div>
                <div class="card-content">
                    <h1 class="card-title">Title</h1>
                    <p class="card-text">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                    <button class="card-btn one">One</button>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="card-wrap">
                <div class="card-header two">
                    <div class="con_img">
                        <img src="/images/2.png" alt="">
                    </div>
                </div>
                <div class="card-content">
                    <h1 class="card-title">Title</h1>
                    <p class="card-text">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                    <button class="card-btn two">Two</button>
                </div>
            </div>
        </div>

        <div class="col-3">
            <div class="card-wrap">
                <div class="card-header three">
                    <div class="con_img">
                        <img src="/images/3.png" alt="">
                    </div>
                </div>
                <div class="card-content">
                    <h1 class="card-title">Title</h1>
                    <p class="card-text">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                    <button class="card-btn three">Three</button>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="card-wrap">
                <div class="card-header four">
                    <div class="con_img">
                        <img src="/images/4.png" alt="">
                    </div>
                </div>
                <div class="card-content">
                    <h1 class="card-title">Title</h1>
                    <p class="card-text">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                    <button class="card-btn four">Four</button>
                </div>
            </div>
        </div>
    </div><br><br>

    <h4>Simple CSS Bar Chart</h4>
    <div class="row ">
        <div class="col-6 ">
            <table
                class="charts-css column show-heading show-labels show-primary-axis show-4-secondary-axes show-data-axes data-spacing-15 hide-data">

                <caption> Chart Heading </caption>

                <thead>
                    <tr>
                        <th scope="col"> Year </th>
                        <th scope="col"> Value </th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <th> 2016 </th>
                        <td style="--size: calc( 20 / 100 );"> 20 </td>
                    </tr>
                    <tr>
                        <th> 2017 </th>
                        <td style="--size: calc( 40 / 100 );"> 40 </td>
                    </tr>
                    <tr>
                        <th> 2018 </th>
                        <td style="--size: calc( 60 / 100 );"> 60 </td>
                    </tr>
                    <tr>
                        <th> 2019 </th>
                        <td style="--size: calc( 80 / 100 );"> 80 </td>
                    </tr>
                    <tr>
                        <th> 2020 </th>
                        <td style="--size: calc( 100 / 100 );"> 100 </td>
                    </tr>
                </tbody>

            </table>


        </div>
        <div class="col-6 ">
            <table
                class="charts-css column show-heading show-labels show-primary-axis show-4-secondary-axes show-data-axes data-spacing-15 hide-data">

                <caption> Chart Heading </caption>

                <thead>
                    <tr>
                        <th scope="col"> Year </th>
                        <th scope="col"> Value </th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <th> 2016 </th>
                        <td style="--size: calc( 20 / 100 );"> 20 </td>
                    </tr>
                    <tr>
                        <th> 2017 </th>
                        <td style="--size: calc( 40 / 100 );"> 40 </td>
                    </tr>
                    <tr>
                        <th> 2018 </th>
                        <td style="--size: calc( 60 / 100 );"> 60 </td>
                    </tr>
                    <tr>
                        <th> 2019 </th>
                        <td style="--size: calc( 80 / 100 );"> 80 </td>
                    </tr>
                    <tr>
                        <th> 2020 </th>
                        <td style="--size: calc( 100 / 100 );"> 100 </td>
                    </tr>
                </tbody>

            </table>


        </div>
    </div>
</div> -->
{{-- @include('layouts.footer') --}}


