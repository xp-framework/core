<?php namespace util\unittest;

use test\{Assert, Test, Values};
use util\{MediaType, MediaTypes};

class MediaTypesTest {

  #[Test]
  public function can_create() {
    new MediaTypes();
  }

  #[Test]
  public function default() {
    Assert::instance(MediaTypes::class, MediaTypes::default());
  }

  #[Test]
  public function unknown() {
    Assert::null(MediaTypes::default()->named('type/unknown'));
  }

  #[Test]
  public function named_text_plain() {
    $type= MediaTypes::default()->named('text/plain');

    Assert::equals('text/plain', $type->template());
    Assert::equals('text', $type->type());
    Assert::equals('plain', $type->subtype());
    Assert::instance('string[]', $type->extensions());
  }

  #[Test, Values(['test.txt', 'test.text'])]
  public function by_filename($filename) {
    $types= MediaTypes::default()->byFilename($filename);

    Assert::equals([new MediaType('text/plain')], [...$types]);
  }

  #[Test, Values(['.htaccess', 'dump'])]
  public function without_type($filename) {
    Assert::equals([], [...MediaTypes::default()->byFilename($filename)]);
  }

  #[Test, Values(['.txt', 'txt'])]
  public function by_extension($extension) {
    $types= MediaTypes::default()->byExtension($extension);

    Assert::equals([new MediaType('text/plain')], [...$types]);
  }

  #[Test]
  public function template_for() {
    Assert::equals('text/plain', MediaTypes::default()->templateFor('test.txt'));
  }

  #[Test]
  public function application_javascript_rfc_4329() {
    Assert::equals(
      [new MediaType('application/javascript'), new MediaType('text/javascript')],
      [...MediaTypes::default()->byFilename('test.js')]
    );
  }

  #[Test]
  public function extend() {
    Assert::equals(
      'application/php-serialized',
      MediaTypes::default()->extend(['application/php-serialized' => ['ser']])->templateFor('user.ser')
    );
  }
}