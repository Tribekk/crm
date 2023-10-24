<?php

namespace Modules\Secure\Analyze\Scanners;

use ReflectionMethod;
use ReflectionAttribute;
use Illuminate\Support\Arr;
use App\Http\Attributes\Roles;
use App\Http\Attributes\Permissions;
use Modules\Secure\Analyze\ScannedArg;
use Modules\Secure\Analyze\ScannedRoute;
use Modules\Secure\Analyze\ScannedAction;
use Illuminate\Validation\Rules\RequiredIf;
use Modules\Secure\Analyze\ScannedArgArray;
use Modules\Secure\Analyze\ScannedArgObject;
use Modules\Secure\Analyze\ScannedRouteCollection;
use Doctrine\Common\Annotations\AnnotationReader;
use function \count;

/**
 * Class HttpScanner
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class RouteActionScanner
{
    
    
    /**
     * @param \Modules\Secure\Analyze\ScannedRouteCollection $routeCollection
     *
     * @return \Modules\Secure\Analyze\ScannedRouteCollection
     */
    public function scan(ScannedRouteCollection $routeCollection): ScannedRouteCollection
    {
        /** @var ScannedRoute $route */
        return $routeCollection
            ->map(fn($route) => $this->scanArgs($route));
    }
    
    
    private function scanArgs(ScannedRoute $route): ScannedRoute
    {
        $route->action = new ScannedAction();
        $this->scanActionMethod($route);
        $route->action->badPractice = array_values(array_unique($route->action->badPractice));
        
        
        return $route;
    }
    
    private function scanActionMethod(ScannedRoute $route): void
    {
        try {
            $reflectionMethod = new ReflectionMethod($route->getActionController(), $route->getActionMethod());
        } catch (\Throwable $exception) {
            dump($exception->getMessage());
            return;
        }
        
        $route->action->phpDoc = $reflectionMethod->getDocComment();
        $this->parsePhpDoc($route);
        $route->action->code = $this->getCodeFunction($reflectionMethod);
        
        /** @var ReflectionAttribute $roleAttribute */
        $roleAttribute = $reflectionMethod->getAttributes(Roles::class);
        if (!empty($roleAttribute)) {
            $route->action->roles = $roleAttribute[0]->getArguments();
        }
        /** @var ReflectionAttribute $roleAttribute */
        $permissionsAttribute = $reflectionMethod->getAttributes(Permissions::class);
        if (!empty($permissionsAttribute)) {
            $route->action->permissions = $permissionsAttribute[0]->getArguments();
        }
        
        $params = $reflectionMethod->getParameters();
        
        $requests = [];
        
        foreach ($params as $param) {
            if (!$param->getType()) {
                $arg = new ScannedArg();
                $arg->name = $param->getName();
                $arg->types [] = 'mixed';
                $route->methodArguments[] = $arg;
                continue;
            }
            
            if ($param->getType()->getName() === \Illuminate\Http\Request::class) {
                continue;
            }
            
            $type = $param->getType()->getName();
            if (in_array($type, ['string', 'int', 'float', 'bool', 'array'])) {
                $arg = new ScannedArg();
                $arg->name = $param->getName();
                $arg->types [] = $type;
                $route->methodArguments[] = $arg;
                continue;
            }
            
            try {
                $instance = new $type();
            } catch (\Throwable $exception) {
                /*dump('_____________________________');
                dump('Не удалось инициализировать ' . $type . ' для ' . $route->actionMethod);
                dump('_____________________________');*/
                continue;
            }
            
            if ($instance instanceof \Illuminate\Database\Eloquent\Model) {
                $arg = new ScannedArg();
                $arg->name = $param->getName();
                $arg->types [] = $instance->getKeyType();
                $arg->class = get_class($instance);
                $route->methodArguments[] = $arg;
                continue;
            }
            if ($instance instanceof \Illuminate\Http\Request) {
                $requests[$param->getName()] = $instance;
                continue;
            }
            /*dump('_____________________________');
            dump('Не удалось определить ' . $type . ' для ' . $route->actionMethod);
            dump('_____________________________');*/
        }
        
        
        foreach ($requests as $param => $instance) {
            if (!method_exists($instance, 'rules') && !method_exists($instance, 'validator')) {
                dump('_____________________________');
                dump('Отсутствуют правила запроса ' . $param . ' - ' . get_class($instance) . ' для ' . $route->actionMethod);
                dump('_____________________________');
                continue;
            }
            try {
                if (method_exists($instance, 'validator')) {
                    $validator = $instance->validator();
                    if (method_exists($validator, 'getRules')) {
                        $rules = $instance->validator()->getRules();
                    } else {
                        continue;
                    }
                } else {
                    $rules = $instance->rules();
                }
            } catch (\Throwable) {
                dump('_____________________________');
                dump('Ошибка получение правил запроса ' . get_class($instance) . ' для ' . $route->actionMethod);
                dump('_____________________________');
                continue;
            }
            // Добавить описание полей
            // dd((new \ReflectionClass($instance))->getDocComment());
            
            $clearRules = $this->rulesToArray($rules);
            $clearRules = $this->prepareRules($clearRules);
            foreach ($clearRules as $field => $clearRule) {
                $route->requestArguments[] = $clearRule;
            }
        }
        
        preg_match_all('/{([$[a-zA-Z_\d]*)}/m', $route->uri, $matches, PREG_SET_ORDER);
        if (!empty($matches)) {
            foreach ($matches as $match) {
                $arg = new ScannedArg();
                $arg->name = $match[1];
                $route->urlArguments[] = $arg;
            }
        }
        
        $this->getAnonymousArgs($reflectionMethod, $route);
    }
    
    private function prepareRules($rules)
    {
        $arguments = [];
        
        foreach ($rules as $field => $rule) {
            if (isset($rule['*'])) {
                $arg = new ScannedArgArray();
                $arg->name = $field;
                
                foreach ($rule as $key => $item) {
                    if ($key !== '*') {
                        $arg->rules [] = $item;
                    }
                }
                
                $arg->items = $this->prepareRules($rule['*']);
                $arguments[] = $arg;
                continue;
            }
            
            $fRules = [];
            $fFields = [];
            if (is_array($rule)) {
                foreach ($rule as $key => $item) {
                    if (is_int($key)) {
                        $fRules[] = $item;
                    } else {
                        $fFields[$key] = $item;
                    }
                }
            } else {
                $fRules = [$rule];
            }
            
            if (!empty($fFields)) {
                $arg = new ScannedArgObject();
                $arg->name = $field;
                $arg->rules = $fRules;
                
                $arg->fields = $this->prepareRules($fFields);
            } else {
                $arg = new ScannedArg();
                $arg->name = $field;
                if (is_string($fRules)) {
                    $arg->rules = [$fRules];
                } else {
                    $arg->rules = $fRules;
                }
            }
            
            foreach ($arg->rules as $r) {
                if (in_array($r, ['string', 'int', 'integer', 'float', 'bool', 'boolean', 'array', 'file', 'email', 'numeric', 'nullable', 'date'])) {
                    $arg->types [] = match ($r) {
                        'numeric' => 'int',
                        'integer' => 'int',
                        'email' => 'string',
                        'nullable' => 'null',
                        'boolean' => 'bool',
                        default => $r
                    };
                }
            }
            
            $arguments[] = $arg;
        }
        
        return $arguments;
    }
    
    /**
     * @param \Modules\Secure\Analyze\ScannedRoute $route
     *
     * @return null|void
     */
    private function parsePhpDoc(ScannedRoute $route)
    {
        if (!isset($route->action->phpDoc)) {
            return null;
        }
        /** @link https://regex101.com/r/xWT74f/1 */
        $re = '/(?<=^|\v)
\h*+\*\h*+
(?:
  (?:
    (?P<annotation>
      @(?P<name>\w++)
      (?:
        (?<=@param)\h++(?P<type>\w++(?:\[\])?)\h++\$(?P<variable>\w++)
        |(?<=@return)\h++(?P<type>\w++(?:\[\])?)
        |(?<=@throws)\h++(?P<class>\w++)
        |(?<=@cache)\h++(?P<time>\d++)
        |(?<=@roles)\h++(?P<roles>\w++(?:\h*+,\h*+\w++)*)
      )?
    )
  )
  (?P<comment>\h++[^\v]++)?
  (?:(?P<comment>\v)\h*+\*\h*+(?P<comment>[^\v@\h\*][^\v]++))*+
  |(?P<description>(?:[^\v@\h\*][^\v]++)
    (?:
      \v\h*+\*\h*+[^\v@\h\*][^\v]++
    )*+
  )
)     /uxsJ';
        
        preg_match_all($re, $route->action->phpDoc, $matches, PREG_SET_ORDER, 0);
        if (isset($matches[0]['description'])) {
            $clearStr = str_replace(["\n", '*'], '', $matches[0]['description']);
            $clearStr = preg_replace('/\s+/', ' ', $clearStr);
            $route->action->description = $clearStr;
        }
        
        foreach ($matches as $match) {
            if ($match['name'] === 'throws' && isset($match['comment'])) {
                $throws = explode('|', $match['comment']);
                foreach ($throws as $throw) {
                    $route->action->throws [] = preg_replace('/\s+/', '', $throw);
                }
            }
        }
    }
    
    /**
     * @param \ReflectionMethod $reflectionMethod
     * @param \Modules\Secure\Analyze\ScannedRoute $route
     *
     * @return void
     */
    private function getAnonymousArgs(ReflectionMethod $reflectionMethod, ScannedRoute $route): void
    {
        $anonymousArgs = $this->scanAnonymousArgs('request\(\)', $route);
        
        $params = $reflectionMethod->getParameters();
        $anonymousRequest = null;
        foreach ($params as $param) {
            if ($param->getType() !== null && $param->getType()->getName() === \Illuminate\Http\Request::class) {
                $anonymousRequest = $param->getName();
            }
        }
        
        if ($anonymousRequest) {
            $anonymousArgs = array_merge(
                $anonymousArgs,
                $this->scanAnonymousArgs('\$' . $anonymousRequest, $route)
            );
        }
        
        
        foreach ($anonymousArgs as $field => $type) {
            $arg = new ScannedArg();
            $arg->name = $field;
            $arg->types [] = $type;
            $arg->rules [] = $type;
            
            $route->anonymousArgs [] = $arg;
        }
    }
    
    /**
     * @param $anonymousName
     * @param \Modules\Secure\Analyze\ScannedRoute $route
     *
     * @return array
     */
    private function scanAnonymousArgs($anonymousName, ScannedRoute $route): array
    {
        $anonymousArgs = [];
        
        preg_match_all('/' . $anonymousName . '\[\'([a-zA-Z_\d)]*)\'\]/m', $route->action->code, $matches, PREG_SET_ORDER);
        if (!empty($matches)) {
            foreach ($matches as $match) {
                $route->action->badPractice [] = $match[0];
                $anonymousArgs[$match[1]] = 'string';
            }
        }
        
        preg_match_all('/' . $anonymousName . '->(post|all|get|json|file|query|has|toArray)\(\)/m', $route->action->code, $matches, PREG_SET_ORDER);
        if (!empty($matches)) {
            foreach ($matches as $match) {
                $route->action->badPractice [] = $match[0];
            }
        }
        
        preg_match_all(
            '/' . $anonymousName . '->(?!post\(|all\(|get\(|json\(|file\(|query\(|has\(|toArray\(|ip\()([a-zA-Z\d_]*)/m',
            $route->action->code,
            $matches,
            PREG_SET_ORDER
        );
        if (!empty($matches)) {
            foreach ($matches as $match) {
                $route->action->badPractice [] = $match[0];
                
                $arg = str_replace(['(', ')'], '', $match[1]);
                $anonymousArgs[$arg] = 'string';
            }
        }
        
        preg_match_all('/([$[a-zA-Z_\d]*)\s?=\s?' . $anonymousName . '->post\(\);/m', $route->action->code, $matches, PREG_SET_ORDER);
        if (!empty($matches)) {
            foreach ($matches as $match) {
                $route->action->badPractice [] = $match[0];
                $newAn = $this->scanAnonymousArgs('\\' . trim($match[1]), $route);
                $anonymousArgs = array_merge($anonymousArgs, $newAn);
            }
        }
        preg_match_all('/([$[a-zA-Z_\d]*)\s?=\s?' . $anonymousName . '->all\(\);/m', $route->action->code, $matches, PREG_SET_ORDER);
        if (!empty($matches)) {
            foreach ($matches as $match) {
                $newAn = $this->scanAnonymousArgs('\\' . trim($match[1]), $route);
                $anonymousArgs = array_merge($anonymousArgs, $newAn);
            }
        }
        preg_match_all('/([$[a-zA-Z_\d]*)\s?=\s?' . $anonymousName . '->toArray\(\);/m', $route->action->code, $matches, PREG_SET_ORDER);
        if (!empty($matches)) {
            foreach ($matches as $match) {
                $newAn = $this->scanAnonymousArgs('\\' . trim($match[1]), $route);
                $anonymousArgs = array_merge($anonymousArgs, $newAn);
            }
        }
        
        preg_match_all('/' . $anonymousName . '->file\(\'([a-zA-Z_\d]*)\'\)/m', $route->action->code, $matchesFile, PREG_SET_ORDER);
        if (!empty($matchesFile)) {
            foreach ($matchesFile as $match) {
                $route->action->badPractice [] = $match[0];
                $arg = $match[1];
                $anonymousArgs[$arg] = 'file';
            }
        }
        preg_match_all('/' . $anonymousName . '->post\(\'([a-zA-Z_\d]*)\'\)/m', $route->action->code, $matchesFile, PREG_SET_ORDER);
        if (!empty($matchesFile)) {
            foreach ($matchesFile as $match) {
                $route->action->badPractice [] = $match[0];
                $arg = $match[1];
                $anonymousArgs[$arg] = 'string';//mixed
            }
        }
        preg_match_all('/' . $anonymousName . '->get\(\'([a-zA-Z_\d]*)\'\)/m', $route->action->code, $matchesFile, PREG_SET_ORDER);
        if (!empty($matchesFile)) {
            foreach ($matchesFile as $match) {
                $route->action->badPractice [] = $match[0];
                $arg = $match[1];
                $anonymousArgs[$arg] = 'string';//mixed
            }
        }
        preg_match_all('/' . $anonymousName . '->json\(\'([a-zA-Z_\d]*)\'\)/m', $route->action->code, $matchesFile, PREG_SET_ORDER);
        if (!empty($matchesFile)) {
            foreach ($matchesFile as $match) {
                $route->action->badPractice [] = $match[0];
                $arg = $match[1];
                $anonymousArgs[$arg] = 'array';//mixed
            }
        }
        return $anonymousArgs;
    }
    
    private function getCodeFunction(ReflectionMethod $method)
    {
        $filename = $method->getFileName();
        $start_line = $method->getStartLine() - 1;
        $end_line = $method->getEndLine();
        $length = $end_line - $start_line;
        
        $source = file($filename);
        return implode("", array_slice($source, $start_line, $length));
    }
    
    private function rulesToArray($rules): array
    {
        $arguments = [];
        foreach ($rules as $key => $rule) {
            $clearRules = [];
            $validator = $rule;
            
            if (is_string($rule)) {
                $validator = explode('|', $rule);
            }
            
            if (is_array($validator) && isset($validator['*'])) {
                $arguments[$key] = [
                    '*' => $this->rulesToArray($validator['*']),
                ];
                continue;
            }
            
            foreach ($validator as $item) {
                if (!is_string($item)) {
                    continue;
                }
                if (is_scalar($item)) {
                    $clearRules[] = $item;
                }
            }
            
            $object = explode('.', $key);
            if (count($object) > 1) {
                Arr::set($arguments, $key, $clearRules);
            } else {
                $arguments[$key] = $clearRules;
            }
        }
        
        return $arguments;
    }
}
