<?php namespace util;

use lang\Value;

class MediaType implements Value {
  private $template, $extensions;

  public function __construct(string $template, array $extensions= []) {
    $this->template= $template;
    $this->extensions= $extensions;
  }

  /** Template is composed of [type]/[subytpe] */
  public function template(): string { return $this->template; }

  /** Type is everything before the "/" */
  public function type(): string { return substr($this->template, 0, strpos($this->template, '/')); }

  /** Subtype is everything after the "/" */
  public function subtype(): string { return substr($this->template, strpos($this->template, '/') + 1); }

  /** @return string[] */
  public function extensions(): array { return $this->extensions; }

  /** @return string */
  public function toString() { return nameof($this).'<'.$this->template.'>'; }

  /** @return string */
  public function hashCode() { return 'M'.crc32($this->template); }

  public function compareTo($value) {
    return $value instanceof self ? $this->template <=> $value->template : 1;
  }

  /** @return string */
  public function __toString() { return $this->template; }
}