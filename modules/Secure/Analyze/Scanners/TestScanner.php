<?php

declare(strict_types=1);

namespace Modules\Secure\Analyze\Scanners;

use Modules\Secure\Analyze\Dto\TestInfo;
use Modules\Secure\Analyze\ScannedRouteCollection;
use Modules\Secure\Analyze\Scanners\Parsers\ParserTests;

/**
 *
 */
class TestScanner
{
    /**
     * @var ParserTests
     */
    private ParserTests $parser;
    
    private ScannedRouteCollection $routeCollection;
    
    /**
     * RouteCoverage constructor.
     *
     */
    public function __construct(ScannedRouteCollection $routeCollection)
    {
        $this->routeCollection = $routeCollection;
        $this->parser = new ParserTests();
    }
    
    /**
     * @return \Modules\Secure\Analyze\ScannedRouteCollection
     */
    public function scan(): ScannedRouteCollection
    {
        $testedRoutes = $this->parser->parse();
        $this->combineData($testedRoutes);
        return $this->routeCollection;
    }
    
    /**
     * @param array $testedRoutes
     */
    private function combineData(array $testedRoutes): void
    {
        /** @var \Modules\Secure\Analyze\ScannedRoute $route */
        foreach ($this->routeCollection as $route) {
            $test = new TestInfo();
            
            foreach ($testedRoutes as $testedRoute) {
                $formattedRoute = preg_replace('/{(.*?)}/', '{$val}', $route->uri);
                if ($testedRoute['url'] === $formattedRoute && in_array($testedRoute['method'], $route->methods)) {
                    $test->files[] = $testedRoute['file'];
                    $test->count++;
                }
            }
            $route->test = $test;
        }
    }
}
