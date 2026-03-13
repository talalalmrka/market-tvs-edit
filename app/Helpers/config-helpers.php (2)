<?php
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\SplFileInfo;
if (!function_exists("arr_flat")) {
  /**
   * Flatten Laravel config array to dot notation.
   *
   * @param array|null $config
   * @param string|null $path
   * @param array|null $flat
   * @return Illuminate\Support\Collection
   */
  function arr_flat(array $array, ?string $path = null, ?array &$flat = null)
  {
    $flat ?? [];
    foreach ($array as $key => $value) {
      $newPath = $path ? "{$path}.{$key}" : $key;
      if (is_array($value)) {
        arr_flat($value, $newPath, $flat);
      } elseif (is_scalar($value) || is_null($value)) {
        $flat[$newPath] = $value;
      }
    }
    return $flat;
  }
}
if (!function_exists("flat_config")) {
  /**
   * Flatten Laravel config array to dot notation.
   *
   * @param string $path
   * @param string|null $path
   * @return Illuminate\Support\Collection
   */
  function flat_config(string $path, ?string $prefix = null)
  {
    $config = raw_config($path);
    return collect(arr_flat($config, $prefix));
  }
}
if (!function_exists("config_rules")) {
  /**
   * Flatten Laravel config array to dot notation.
   *
   * @param string $path
   * @param string|null $path
   * @return Illuminate\Support\Collection
   */
  function config_rules(string $path, ?string $prefix = null)
  {
    $flat = flat_config($path, $prefix);
    return $flat->map(function ($value, $key) {
      if (is_string($value)) {
        return ["required", "string", "max:255"];
      }
      if (is_bool($value)) {
        return ["boolean"];
      }
      if (is_int($value)) {
        return ["required", "integer"];
      }
      if (is_null($value)) {
        return ["nullable", "string", "max:255"];
      }
      return [];
    });
  }
}

if (!function_exists("flat_config_options")) {
  /**
   * Flatten Laravel config array to dot notation.
   *
   * @param array|null $config
   * @param string|null $path
   * @return array
   */
  function flat_config_options(
    ?array $config = null,
    ?string $path = null
  ): array {
    $flat = collect(flat_config($config, $path));
    $out = [];
    $flat->each(function ($value, $key) use (&$out) {
      $rules = [];
      if (is_string($value)) {
        $rules = ["required", "string", "max:255"];
      }
      if (is_bool($value)) {
        $rules = ["boolean"];
      }
      if (is_int($value)) {
        $rules = ["required", "integer"];
      }
      if (is_null($value)) {
        $rules = ["nullable", "string", "max:255"];
      }
      $title = Str::title(Str::replace([".", "_", "-"], " ", $key));
      $transKey = "config.{$key}";
      $trans = __($transKey);
      $label = $trans !== $transKey ? $trans : $title;
      $out[] = [
        "id" => $key,
        "type" => gettype($value),
        "label" => $label,
        "value" => $value,
        "rules" => $rules,
      ];
    });
    return $out;
  }
}
if (!function_exists("config_options")) {
  /**
   * Flatten Laravel config array to dot notation.
   *
   * @param string $path
   * @param array|null $config
   * @return Illuminate\Support\Collection
   */
  function config_options(string $path, ?array $config = null)
  {
    $flat = collect(flat_config($config, $path));
    $out = [];
    $flat->each(function ($value, $key) use (&$out) {
      $rules = [];
      if (is_string($value)) {
        $rules = ["required", "string", "max:255"];
      }
      if (is_bool($value)) {
        $rules = ["boolean"];
      }
      if (is_int($value)) {
        $rules = ["required", "integer"];
      }
      if (is_null($value)) {
        $rules = ["nullable", "string", "max:255"];
      }
      $title = Str::title(Str::replace([".", "_", "-"], " ", $key));
      $transKey = "config.{$key}";
      $trans = __($transKey);
      $label = $trans !== $transKey ? $trans : $title;
      $out[] = [
        "id" => $key,
        "type" => gettype($value),
        "label" => $label,
        "value" => $value,
        "rules" => $rules,
      ];
    });
    return $out;
  }
}

if (!function_exists("config_files")) {
  /**
   * Render config sidebar.
   * return Illuminate\Support\Collection
   */
  function config_files()
  {
    $files = collect(File::files(config_path()))
      ->filter(
        fn(SplFileInfo $file) => Str::replace(
          $file->getFilenameWithoutExtension(),
          "",
          $file->getFileName()
        ) === ".php"
      )
      ->sortBy(fn(SplFileInfo $file) => $file->getFilenameWithoutExtension());
    return $files;
  }
}

if (!function_exists("config_sidebar_items")) {
  /**
   * Render config sidebar.
   */
  function config_sidebar_items()
  {
    return config_files()->map(function (SplFileInfo $file) {
      $key = $file->getFilenameWithoutExtension();
      $title = Str::title(Str::replace([".", "_", "-"], " ", $key));
      $transKey = "config.{$key}";
      $trans = __($transKey);
      $label = $trans !== $transKey ? $trans : $title;
      return [
        "label" => $label,
        "href" => route("dashboard.config", $key),
        "icon" => config("icons.config.{$key}"),
        "navigate" => true,
        "atts" => [
          "wire:current" => "active",
        ],
      ];
    });
  }
}

if (!function_exists("config_sidebar")) {
  /**
   * Render config sidebar.
   */
  function config_sidebar()
  {
    $args = [
      "label" => __("Config"),
      "icon" => "bi-gear-wide-connected",
      "open" => true,
      "items" => config_sidebar_items(),
    ];
    return view("components.nav-link-collapse", $args)->render();
  }
}

if (!function_exists("raw_config")) {
  /**
   * Get config array from file by path.
   * @param string $key
   */
  function raw_config($path)
  {
    $filePath = config_path($path . ".php");
    if (!File::exists($filePath)) {
      abort(404);
    }
    return require $filePath;
  }
}
