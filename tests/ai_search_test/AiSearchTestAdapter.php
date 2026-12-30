<?php

/**
 * Returns a fixed embedding, an empty one, or an error, and records each call.
 */
class AiSearchTestAdapter extends AITestSupportAdapter {

  /**
   * What embedding() does next: 'success', 'empty' or 'throw'.
   */
  public static $mode = 'success';

  /**
   * Arguments of each embedding() call.
   */
  public static $calls = [];

  public function embedding(string $input, string $model, bool $log = TRUE): array {
    self::$calls[] = ['input' => $input, 'model' => $model];
    if (self::$mode === 'throw') {
      throw new Exception('boom');
    }
    return self::$mode === 'empty' ? [] : [0.11, 0.22];
  }

}
