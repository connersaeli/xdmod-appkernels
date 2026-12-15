<?php

use AppKernel\Arr\Explorer;
use AppKernel\Arr\Parser;

// --------------------------------------------------------------------------------
// This class provides a mechanism for instantiating applicaiton kernel
// explorers and parsers based on the source of the data.  Parsers must
// implement the iAppKernelParser interface and explorers must implement the
// iAppKernelExplorer interface.
// --------------------------------------------------------------------------------
class AppKernel
{
  // -------------------------------------------------------------------------
  // Instantiate an application kernel explorer based on specified source.
  //
  // @param $source The source of the data to parse
  // @param $config An array containing source-specific configuration directives
  // @param $logger An optional PEAR::Log class used for logging
  //
  // @returns An instance of the appropriate application kernel explorer, which
  //   must implement the iAppKernelExplorer interface
  //
  // @throws Exception If the explorer class was not found/defined
  // @throws Exception If the explorer class does not implement iAppKernelExplorer
  //
  // @see iAppKernelExplorer
  // -------------------------------------------------------------------------

  public static function explorer($source, array $config = NULL, \Psr\Log\LoggerInterface $logger = NULL)
  {
    if ( empty($source) )
    {
      throw new Exception("No application kernel source provided");
    }

    return new Explorer($config, $logger);
  }

  // --------------------------------------------------------------------------------
  // Instantiate an application kernel parser based on the specified source
  //
  // @param $source The source of the data to parse
  // @param $config An array containing source-specific configuration directives
  // @param $logger An optional PEAR::Log class used for logging
  //
  // @returns An instance of the appropriate application kernel parser, which
  //   must implement the iAppKernelParser interface
  //
  // @throws Exception If the parser class was not found
  // @throws Exception If the parser class does not implement iAppKernelParser
  //
  // @see iAppKernelParser
  // --------------------------------------------------------------------------------

  public static function parser($source, array $config = NULL, \Psr\Log\LoggerInterface $logger)
  {
    if ( empty($source) )
    {
      throw new Exception("No application kernel source provided");
    }

    return new Parser($config, $logger);

  }  // parser()

  // -------------------------------------------------------------------------
  // Private constructor so this class cannot be instantiated
  // -------------------------------------------------------------------------

  private function __construct() {}

}  // class AppKernel
?>
