<?php

namespace App\Classes\OpenAPI;

use Symfony\Component\Yaml\Yaml;

class Spec
{
    /**
     * Original yaml structure
     *
     * @var string
     */
    private $open_api_spec_yaml;

    /**
     * Yaml parsed into an array
     *
     * @var mixed
     */
    private $open_api_spec_array;

    /**
     * Organized endpoints
     *
     * Each path can have several endpoints according to actions (GET, POST, PATCH, etc),
     * also, in the spec tags are set in order to organize the endpoints in the documentation.
     * The idea is have a organized array by category (tags), with the different endpoints.
     *
     * @var array
     */
    private $endpoints;

    /**
     * Spec constructor.
     *
     * @param $open_api_spec_yaml
     */
    public function __construct($open_api_spec_yaml)
    {
        try {
            $this->open_api_spec_yaml = $open_api_spec_yaml;
            $this->open_api_spec_array = Yaml::parse($this->open_api_spec_yaml);
            $this->setEndpoints();

        } catch (\Throwable $e) {
            print_r($e); die;
        }
    }

    /**
     * Organize the endpoints by category
     *
     * The categories are the tags set in each path in the openapi spec,
     * also path, and action are set as endpoint elements.
     *
     * @return void
     */
    public function setEndpoints(): void
    {
        $endpoints = [];

        foreach ($this->open_api_spec_array['paths'] as $path => $requests) {
            foreach ($requests as $action => $request) {

                if (isset($request['tags'])) {
                    foreach ($request['tags'] as $tag) {
                        $request['path'] = $path;
                        $request['method'] = $action;

                        if (!isset($endpoints[$tag])) {
                            $endpoints[$tag] = [];
                        }

                        $endpoints[$tag][] = $request;
                    }
                }

            }
        }

        $this->endpoints = $endpoints;
    }

    /**
     * Return the openApi version used in the spec
     *
     * @return string
     */
    public function getOpenApiVersion(): string
    {
        return $this->open_api_spec_array['openapi'];
    }

    /**
     * Return the API info set in the spec
     *
     * @return array
     */
    public function getInfo(): array
    {
        return $this->open_api_spec_array['info'];
    }

    /**
     * Return paths data as it is coming from spec
     *
     * @return array
     */
    public function getPaths(): array{
        return $this->open_api_spec_array['paths'];
    }

    /**
     * Return the organized endpoints
     *
     * @return array
     */
    public function getEndpoints(): array
    {
        return $this->endpoints;
    }
}
