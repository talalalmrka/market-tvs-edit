<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\ConfigItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SettingController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index(Request $request)
  {
    $query = Setting::query();
    $search = $request->get("search");
    if (!empty($search)) {
      $query->where(function ($q) use ($search) {
        foreach (["type", "key", "value"] as $col) {
          $q->orWhere($col, "like", "%{$search}%");
        }
      });
    }
    $query->orderBy("key");
    return dd($query->get()->toArray());
  }
  /**
   * Display a listing of the resource.
   */
  public function seed(Request $request)
  {
    $settings = ConfigItem::settings();
    $search = $request->get("search");
    if (!empty($search)) {
      $settings = $settings->filter(function (Setting $setting) use ($search) {
        foreach (["type", "key", "value"] as $col) {
          if (Str::contains($setting->{$col}, Str::lower($search))) {
            return true;
          }
        }
        return false;
      });
    }
    return dd($settings->toArray());
  }
  public function sidebarItems(Request $request)
  {
    dd(Setting::sidebarItems());
  }

  public function sidebar(Request $request)
  {
    return Setting::sidebar();
  }
  
  public function page(Request $request, string $page)
  {
  	$query = Setting::withPath($page);
  	$search = $request->get("search");
    if (!empty($search)) {
    	$query->where(function($q) use($search){
    		foreach (['type', 'key', 'value'] as $col){
    			$q->orWhere($col, 'like', "%{$search}%");
    		}
    	});
    }
    dd($query->get()->toArray());
  }
  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    //
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
    //
  }

  /**
   * Display the specified resource.
   */
  public function show(Setting $setting)
  {
    dd($setting);
  }
  public function item(string $key)
  {
    $setting = Setting::query()->firstWhere("key", $key);
    dd($setting);
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(Setting $setting)
  {
    //
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, Setting $setting)
  {
    //
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(Setting $setting)
  {
    //
  }
}
