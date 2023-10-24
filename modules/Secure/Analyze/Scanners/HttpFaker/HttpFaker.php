<?php

namespace Modules\Secure\Analyze\Scanners\HttpFaker;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Modules\Secure\Analyze\ScannedArg;
use Modules\Secure\Analyze\ScannedRoute;
use Modules\Secure\Analyze\Dto\UploadFile;
use Modules\Secure\Analyze\ScannedArgArray;
use Modules\Secure\Analyze\ScannedArgObject;

/**
 * Class HttpFaker
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class HttpFaker
{
    /**
     * Формирование фейковых данных для роута
     *
     * @param \Modules\Secure\Analyze\ScannedRoute $route
     *
     * @return array
     * @throws \Exception
     */
    public function prepareFakeData(ScannedRoute $route): RequestFake
    {
        $request = new RequestFake();
        $request->type = $this->getRequestType($route);
        
        $fields = array_merge($route->requestArguments, $route->methodArguments, $route->anonymousArgs);
        
        $data = $this->fillFake($fields);
        $request->uri = $this->prepareUri($route, $fields);
        $request->body = $this->prepareBody($request->type, $data);
        
        
        return $request;
    }
    
    /**
     * @param $fields
     *
     * @return array|array[]|false[]|\Modules\Secure\Analyze\Dto\UploadFile[]|null[]|string[]
     * @throws \Exception
     */
    private function fillFake($fields): array
    {
        $result = [];
        
        foreach ($fields as $field) {
            /** @var ScannedArgArray $field */
            if ($field instanceof ScannedArgArray) {
                $fakeValue = $this->fillFake($field->items);
                $result[$field->name] = [$fakeValue];
                continue;
            }
            /** @var ScannedArgObject $field */
            if ($field instanceof ScannedArgObject) {
                $fakeValue = $this->fillFake($field->fields);
                $result[$field->name] = $fakeValue;
                continue;
            }

            /** @var ScannedArg $field */
            $val = config('scanner.custom_values')[$route->uri][$field->name] ?? null;
            if ($val !== null) {
                $result[$field->name] = $val;
                continue;
            }
            
            /** @var ScannedArg $field */
            $val = config('scanner.priority_values')[$field->name] ?? null;
            if ($val !== null) {
                $result[$field->name] = $val;
                continue;
            }
            
            $fakeValue = match (true) {
                in_array('email', $field->rules) => Str::random(10) . '@secure.test',
                in_array('date', $field->rules) => Carbon::now()->format('Y-m-d'),
                in_array('string', $field->types) => Str::random(10),
                in_array('integer', $field->types) => random_int(1, 10),
                in_array('boolean', $field->types) => (bool)random_int(0, 1),
                in_array('null', $field->types) => null,
                in_array('file', $field->types) => new UploadFile(
                    name: $field->name,
                    contents: 'text',
                    filename: 'text.txt',
                ),
                in_array('array', $field->types) => [],
                default => Str::random(5),
            };
            $result[$field->name] = $fakeValue;
        }
        return $result;
    }
    
    /**
     * @param \Modules\Secure\Analyze\ScannedRoute $route
     *
     * @return string
     */
    public function prepareUri(ScannedRoute $route, $fields): string
    {
        $uri = trim($route->uri);
        $uri = htmlspecialchars($uri);
        
        $values = config('scanner.priority_values');
        foreach ($values as $key => $value) {
            if (strpos($uri, '{' . $key . '}')) {
                $uri = str_replace('{' . $key . '}', $value, $uri);
            }
        }
        if ($route->isGetRequest()){
            foreach ($fields as $key => $value) {
                if (strpos($uri, '{' . $key . '}')) {
                    $uri = str_replace('{' . $key . '}', $value, $uri);
                }
            }
        }
        
        return $uri;
    }
    
    /**
     * @param \Modules\Secure\Analyze\ScannedRoute $route
     * @param $data
     *
     * @return string
     */
    private function getRequestType(ScannedRoute $route): string
    {
        if ($route->isGetRequest()) {
            return 'query';
        }
        
        $type = 'form_params';
        
        /** @var ScannedArg|ScannedArgArray|ScannedArgObject $value */
        foreach ($route->requestArguments as $value) {
            if (($value instanceof ScannedArg) && in_array('file', $value->types)) {
                return 'multipart';
            }
        }
        
        /** @var ScannedArg|ScannedArgArray|ScannedArgObject $value */
        foreach ($route->anonymousArgs as $value) {
            if (($value instanceof ScannedArg) && in_array('file', $value->types)) {
                return 'multipart';
            }
        }
        return $type;
    }
    
    /**
     * @param $type
     * @param $data
     *
     * @return array
     */
    private function prepareBody($type, $data)
    {
        $body = [];
        foreach ($data as $field => $value) {
            if ($type === 'multipart') {
                if ($value instanceof UploadFile) {
                    $item = [
                        'name' => $value->name,
                        'contents' => $value->contents,
                        'filename' => $value->filename,
                    ];
                } else {
                    $item = [
                        'name' => $field,
                        'contents' => $value,
                    ];
                }
                $body[] = $item;
            } else {
                $body[$field] = $value;
            }
        }
        
        return $body;
    }
    
}
