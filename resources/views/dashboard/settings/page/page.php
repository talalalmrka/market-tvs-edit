<?php

use App\Livewire\Components\DashboardPage;

use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use App\Models\Setting;
use Illuminate\Support\Facades\File;

new #[Title("Settings")] class extends DashboardPage {
  public $path;
  public $form = [];
  public $prefix = "form";
  public $search = "";
  public function mount(string $path)
  {
    $this->path = $path;
    $this->loadForm();
  }
  protected function loadForm()
  {
    $this->settings()->each(function (Setting $setting) {
      data_set($this->form, $setting->key, $setting->value);
    });
  }
  protected function rules()
  {
    $rules = [];
    foreach ($this->settings() as $setting) {
    	$path = "form.{$setting->key}";
      if ($setting->type === "string") {
        $rules[$path] = ["required", "string", "max:255"];
      }elseif ($setting->type === "boolean") {
        $rules[$path] = ["boolean"];
      }elseif ($setting->type === "integer") {
        $rules[$path] = ["required", "integer"];
      }elseif ($setting->type === "NULl") {
        $rules[$path] = ["nullable", "string", "max:255"];
      }else{
      	$rules[$path] = [];
      }
    }
    return $rules;
  }

  #[Computed]
  public function settings()
  {
    $query = Setting::withPath($this->path);
    if (!empty($this->search)) {
      $query->where(function ($q) use ($search) {
        foreach (["type", "key", "value"] as $col) {
          $q->orWhere($col, "like", "%{$this->search}%");
        }
      });
    }
    return $query->get();
  }

  public function updatedForm($value, $prop)
  {
    $this->validateOnly("form.{$prop}");
  }

  public function save()
  {
    $validated = $this->validate();
    $data = arr_flat($validated);
    dd($data);
    $save = $this->saveFile();
    if ($save) {
      $this->addSuccess("save", __("Saved"));
    } else {
      $this->addError("save", __("Save failed!"));
    }
    // dd($validated);
  }
  public function render()
  {
    return view("dashboard::settings.page.page")->layout(
      "layouts::app.sidebar",
      [
        "title" => Str::title($this->path),
      ]
    );
  }
};
