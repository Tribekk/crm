# Modal window for Vue

Library for displaying modal windows in vue

##Usage

```vue
<template>
  <div>
    <span @click="$refs.exampleModal.show()" :path="'example'">
      Show Modal        
    </span>
    
    <modal ref="exampleModal" historyMode="true" path="/example-path">
      <template v-slot:title>
        Example title
      </template>
      <template v-slot:body>
        Example body
      </template>
      <template v-slot:footer>
        Example footer
      </template>
    </modal>
  </div>
</template>

<script>
import Modal from '@Modal';

export default {
  name: 'ModalUsageExample',
  components: {
    Modal
  },
}
</script>
```

### Props
| Name            | Description                                                            |
| --------------- | ---------------------------------------------------------------------- |
| historyMode     | if the modal needs to be taken into account in history                 |
| path            | Route path - if historyMode = true                                     |
| clickOutside    | Hide window when clicked outside the modal                             |
| blur            | Blur the background                                                    |

### Event
| Name            | Description                                                            |
| --------------- | ---------------------------------------------------------------------- |
| show            | will be called when the modal is show                                  |
| hide            | will be called when the modal is hidden                                |


##Example PC
![Example PC](http://ipic.su/img/img7/fs/exampe-PC.1614541552.gif)

##Example Mobile
![Example Mobile](http://ipic.su/img/img7/fs/exampe-movile.1614541613.gif)
