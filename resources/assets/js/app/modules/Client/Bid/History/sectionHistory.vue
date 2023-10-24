<template>
  <div class="page-body__component">
    <div >
      <table class="table table-report max-md:table-adaptive">
        <thead>
        <tr>
          <th>
            Дата
            <i @click="sort = !sort" class="fa fa-fw fa-sort"/>
          </th>
          <th>Время</th>
          <th>Объект</th>
          <th>Поле</th>
          <th>Было</th>
          <th>Стало</th>
          <th>ФИО изменившего</th>
        </tr>
        </thead>
        <tbody>
        <tr
          v-for="(item, i) in bankHistory"
          :key="i"
          :data-id="item.id"
        >
          <td data-col-name="date" v-text="item['date']" class="bid-client-col"/>
          <td data-col-name="time" v-text="item['time']" class="bid-client-col"/>
          <td data-col-name="object" v-text="item['object']" class="bid-client-col"/>
          <td data-col-name="field" v-text="item['field']" class="bid-client-col"/>
          <td data-col-name="in" class="bid-client-col">
            <div>{{ localizeValue(item['in']) }}</div>
          </td>
          <td data-col-name="out" class="bid-client-col">
            <div>{{ localizeValue(item['out']) }}</div>
          </td>
          <td data-col-name="fio" v-text="item['fio']" class="bid-client-col"/>
        </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>

export default {
  name: 'SectionHistory',
  props: {
    bankHistory: {
      required: true
    }
  },
  data() {
    return {
      sort: true,
    };
  },
  methods: {
    localizeValue(value) {
      if (value === undefined || value === null || value === 'undefined' || value === 'null') {
        return 'Не задано';
      }
      const _value = value.toString();
      if (_value === 'true') {
        return 'Да';
      }
      if (_value === 'false') {
        return 'Нет';
      }
      return value.replaceAll(':', ': ').replaceAll(',', ', ');
    },
  },
};
</script>

<style scoped lang="scss">
.table {

  tr {
    td[data-col-name="date"]:before {
      content: 'Дата';
    }

    td[data-col-name="time"]:before {
      content: 'Время';
    }

    td[data-col-name="object"]:before {
      content: 'Объект';
    }

    td[data-col-name="field"]:before {
      content: 'Поле';
    }

    td[data-col-name="in"]:before {
      content: 'Было';
    }

    td[data-col-name="out"]:before {
      content: 'Стало';
    }

    td[data-col-name="fio"]:before {
      content: 'ФИО'  ;
    }

  }
}

</style>
