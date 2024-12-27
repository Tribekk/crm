<template>
  <div class="content">
    <div class="grid grid-cols-12 gap-6 mt-5">
      <router-link :to="{name:'analytics-created-bids'}" class="col-span-12 sm:col-span-4">
        <div class="box p-4">
          <div>
            <h4 class="text-black text-lg font-bold">
              Созданные заявки
            </h4>
            <div class="text-black text-sm text-gray-400 mt-2">
              <p>Созданные заявки за период в разрезе менеджеров и отделов</p>
              <p>Количество, сумма БГ, сумма кредитов, бюджет</p>
            </div>
          </div>
        </div>
      </router-link>
      <router-link :to="{name:'analytics-issued-bg'}" class="col-span-12 sm:col-span-4">
        <div class="box p-4">
          <div>
            <h4 class="text-black text-lg font-bold">
              Выданные гарантии
            </h4>
            <div class="text-black text-sm text-gray-400 mt-2">
              <p>Выданные заявки за период в разрезе менеджеров и отделов</p>
              <p>Количество, сумма БГ, сумма кредитов, бюджет</p>
            </div>
          </div>
        </div>
      </router-link>
      <router-link :to="{name:'analytics-advertising-traffic'}" class="col-span-12 sm:col-span-4">
        <div class="box p-4">
          <div>
            <h4 class="text-black text-lg font-bold">
              Рекламный трафик
            </h4>
            <div class="text-black text-sm text-gray-400 mt-2">
              <p>Анализ рекламного трафика в разрезе менеджеров и отделов</p>
              <p>Новый заявки, выданные заявки: количество, сумма, бюджет</p>
            </div>
          </div>
        </div>
      </router-link>
      <router-link :to="{name:'analytics-pl'}" class="col-span-12 sm:col-span-4">
        <div class="box p-4">
          <div>
            <h4 class="text-black text-lg font-bold">
              P&L
            </h4>
            <div class="text-black text-sm text-gray-400 mt-2">
              <p>Выдачи за период</p>
              <p>Компании, дата выдачи, банк/портал, ЛК выдачи, тариф банка, КВ, агенты, доходы, ЗП</p>
            </div>
          </div>
        </div>
      </router-link>
      <router-link :to="{name:'analytics-pl'}" class="col-span-12 sm:col-span-4">
        <div class="box p-4">
          <div>
            <h4 class="text-black text-lg font-bold">
              Еженедельный отчет по выручке
            </h4>
            <div class="text-black text-sm text-gray-400 mt-2">
              <p>В разрезе менеджеров</p>
              <p>Кол-во сделок, выручка, средняя выручка за 3 мес, выручка за полугодие</p>
            </div>
          </div>
        </div>
      </router-link>
      <router-link :to="{name:'consolidated-banks'}" class="col-span-12 sm:col-span-4">
        <div class="box p-4">
          <div>
            <h4 class="text-black text-lg font-bold">
              Сводный отчет по банкам
            </h4>
            <div class="text-black text-sm text-gray-400 mt-2">
              <p>Сумма КВ в разрезе каждого банка за период</p>
            </div>
          </div>
        </div>
      </router-link>
      <router-link :to="{name:'internship-effectiveness'}" class="col-span-12 sm:col-span-4">
        <div class="box p-4">
          <div>
            <h4 class="text-black text-lg font-bold">
              Эффективность стажировки
            </h4>
            <div class="text-black text-sm text-gray-400 mt-2">
              <p>Эффективность работы менеджеров в первый год</p>
            </div>
          </div>
        </div>
      </router-link>
      <router-link :to="{name:'monitoring-task-execution-time'}" class="col-span-12 sm:col-span-4">
        <div class="box p-4">
          <div>
            <h4 class="text-black text-lg font-bold">
              Мониторинг времени выполнения задач
            </h4>
            <div class="text-black text-sm text-gray-400 mt-2">
              <p>Контроль времени, затраченного аналитиками на выполнение задач</p>
            </div>
          </div>
        </div>
      </router-link>
      <router-link :to="{name:'monitoring-closed-task'}" class="col-span-12 sm:col-span-4">
        <div class="box p-4">
          <div>
            <h4 class="text-black text-lg font-bold">
              Контроль закрытых аналитиком задач
            </h4>
            <div class="text-black text-sm text-gray-400 mt-2">
              <p>Контроль закрытых аналитиками задач с момента постановки менеджерами за 24 часа</p>
            </div>
          </div>
        </div>
      </router-link>
      <router-link :to="{name:'plan-fact'}" class="col-span-12 sm:col-span-4">
        <div class="box p-4">
          <div>
            <h4 class="text-black text-lg font-bold">
              План/факт
            </h4>
            <div class="text-black text-sm text-gray-400 mt-2">
              <p>Контроль выполнения нормативов скорости работы аналитиков над задачами</p>
            </div>
          </div>
        </div>
      </router-link>
<!--      <router-link :to="{name:'production-standard-hours'}" class="col-span-12 sm:col-span-4">-->
<!--        <div class="box p-4">-->
<!--          <div>-->
<!--            <h4 class="text-black text-lg font-bold">-->
<!--              Выработка нормы часов за месяц-->
<!--            </h4>-->
<!--            <div class="text-black text-sm text-gray-400 mt-2">-->
<!--              <p>-->
<!--                Контроль загруженности рабочего времени аналитика исходя из количества рабочего времени в соответствии-->
<!--                с производственным календарём (регулярный восьмичасовой рабочий день)-->
<!--              </p>-->
<!--            </div>-->
<!--          </div>-->
<!--        </div>-->
<!--      </router-link>-->
      <router-link :to="{name:'task-efficiency'}" class="col-span-12 sm:col-span-4">
        <div class="box p-4">
          <div>
            <h4 class="text-black text-lg font-bold">
              Эффективность задач, поставленных ОП в ОА
            </h4>
            <div class="text-black text-sm text-gray-400 mt-2">
              <p>Оценка эффективности задач, поставленных ОП в ОА</p>
            </div>
          </div>
        </div>
      </router-link>
    </div>
  </div>
</template>
<script>

export default {
  name: "Analytics",
}
</script>
