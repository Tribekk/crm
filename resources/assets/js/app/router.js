import Vue from "vue";
import Router from "vue-router";
import Store from "./store/store";

Vue.use(Router);


let Error403 = () => import("@app/modules/Base/Errors/Error403.vue");
let Error404 = () => import("@app/modules/Base/Errors/Error404.vue");
let ErrorSessionAlreadyExists = () => import("@app/modules/Base/Errors/ErrorSessionAlreadyExists.vue");
let Notification = () => import ('@app/modules/Base/Notification/Index.vue');
let SettingsIndex = () => import ('@app/Page/Settings/Index.vue');
let SettingsProfile = () => import ('@app/Page/Settings/SubPage/Profile.vue');
let SettingsNotifications = () => import ('@app/Page/Settings/SubPage/Notifications.vue');
let SecurityPage = () => import ('@app/Page/Settings/SubPage/SecurityPage.vue');
let UsersCreate = () => import ('@app/Page/Users/Create/Index.vue');
let UsersList = () => import ('@app/Page/Users/List/Index.vue');
let UsersShow = () => import ('@app/Page/Users/Show/Index.vue');
let Roles = () => import ('@app/Page/Roles/Roles.vue');
let SingleRole = () => import ('@app/Page/Roles/SingleRole.vue');
let UserProfile = () => import ('@app/Page/Users/Show/Pages/Profile/Profile.vue');
let UserEntity = () => import ('@app/Page/Users/Show/Pages/Entity/Entity.vue');
let UserPermission = () => import ('@app/Page/Users/Show/Pages/Permissions/Permission.vue');
let UserEmployee = () => import ('@app/Page/Users/Show/Pages/Employee/Employee.vue');
let UserMail = () => import ('@app/Page/Users/Show/Pages/Mail/Mail.vue');
const Properties = () => import('@app/Page/ProjectSettings/Properties/Index.vue')
const Directories = () => import('@app/Page/Directories/Directories')
const DirectoryOrganizations = () => import('@app/Page/Directories/Organizations')
const DirectoryDepartments = () => import('@app/Page/Directories/Departments')
const DirectoryTaskTypes = () => import('@app/Page/Directories/TaskTypes')
const DirectoryDocuments = () => import('@app/Page/Directories/Documents/Documents.vue')
const DirectorySingleDocument = () => import('@app/Page/Directories/Documents/SingleDocument.vue')
const ActivityUserIndex = () => import('@app/Page/History/Activity/User/Index.vue');
const BrokerCompanies = () => import("@app/modules/Broker/Companies/Companies.vue");
const BrokerCompany = () => import("@app/modules/Broker/Companies/Company.vue");
const BrokerCompanyData = () => import("@app/modules/Broker/Companies/CompanyData.vue");
const BrokerCompanyBalance = () => import("@app/modules/Broker/Companies/CompanyBalance.vue");
const BrokerCompanyTax = () => import("@app/modules/Broker/Companies/CompanyTax.vue");
const BrokerCompanyFounders = () => import("@app/modules/Broker/Companies/CompanyFounders.vue");
const BrokerCompanyLicenses = () => import("@app/modules/Broker/Companies/CompanyLicenses.vue");
const BrokerCompanyOkved = () => import("@app/modules/Broker/Companies/CompanyOkved.vue");
const BrokerCompanyContacts = () => import("@app/modules/Broker/Companies/CompanyContacts.vue");
const BrokerCompanyDirectors = () => import("@app/modules/Broker/Companies/CompanyDirectors.vue");
const BrokerCompanyContracts = () => import("@app/modules/Broker/Companies/CompanyContracts.vue");
const BrokerCompanyBankRegistry = () => import("@app/modules/Broker/Companies/CompanyBankRegistry.vue");
const BrokerCompanyMspSupports = () => import("@app/modules/Broker/Companies/CompanyMspSupports.vue");
const BrokerCompanyRnp = () => import("@app/modules/Broker/Companies/CompanyRnp.vue");
const BrokerCompanyLegalCases = () => import("@app/modules/Broker/Companies/CompanyLegalCases.vue");
const BrokerCompanyAccountSuspensions = () => import("@app/modules/Broker/Companies/CompanyAccountSuspensions.vue");
const BrokerCompanyFederalMessages = () => import("@app/modules/Broker/Companies/CompanyFederalMessages.vue");
const BrokerCompanyEvents = () => import("@app/modules/Broker/Companies/CompanyEvents.vue");
const BrokerCompanySeller = () => import("@app/modules/Broker/Companies/CompanySeller.vue");
const BrokerCompanyScoring = () => import("@app/modules/Broker/Companies/CompanyScoring.vue");
const BrokerWinners = () => import("@app/modules/Broker/Winners/Winners.vue");
const BrokerWinner = () => import("@app/modules/Broker/Winners/Winner.vue");
// Аналитика
const Analytics = () => import('@app/modules/Analytics')
const AnalyticsCreatedBids = () => import('@app/modules/Analytics/CreatedBids')
const AnalyticsIssuedBg = () => import('@app/modules/Analytics/IssuedBg')
const AnalyticsAdvertisingTraffic = () => import('@app/modules/Analytics/AdvertisingTraffic')
const AnalyticsPL = () => import('@app/modules/Analytics/PL')
const AnalyticsRevenue = () => import('@app/modules/Analytics/Revenue')
const ConsolidatedBanks = () => import('@app/modules/Analytics/ConsolidatedBanks')
const InternshipEffectiveness = () => import('@app/modules/Analytics/InternshipEffectiveness')
const MonitoringTaskExecutionTime = () => import('@app/modules/Analytics/MonitoringTaskExecutionTime')
const MonitoringClosedTask = () => import('@app/modules/Analytics/MonitoringClosedTask')
const PlanFact = () => import('@app/modules/Analytics/PlanFact')
const ProductionStandardHours = () => import('@app/modules/Analytics/ProductionStandardHours')
const TaskEfficiency = () => import('@app/modules/Analytics/TaskEfficiency')

const Tasks = () => import("@app/modules/CRM/Tasks/Pages/Tasks.vue");
const Task = () => import("@app/modules/CRM/Tasks/Task/Task.vue");

const CrmDesktop = () => import("@app/modules/CRM/Desktop/Index.vue");

const CrmDeals = () => import("@app/modules/CRM/Deals/Deals.vue");
const CrmBoard = () => import("@app/modules/CRM/Board/Board.vue");
const CrmDeal = () => import("@app/modules/CRM/Deals/Deal.vue");
const CrmCompanies = () => import("@app/modules/CRM/Company/List/Companies.vue");
const CrmCompany = () => import("@app/modules/CRM/Company/Company.vue");
const FileCloud = () => import("@app/modules/CRM/FileCloud/FileCloud.vue");
const Documents = () => import("@app/modules/Documents/Documents.vue");

const router = new Router({
    mode: "history",
    base: 'app',
    routes: [
      {
        path: "/",
        redirect: {name: "desktop"}
      },
      {
        name: "desktop",
        path: "/desktop",
        component: CrmDesktop,
        meta: {
          title: "Рабочий стол"
        }
      },
      {
        name: "deals",
        path: "/deals",
        component: CrmDeals,
        meta: {
          title: "Все сделки"
        }
      },
      {
        name: "notification-index",
        path: "/notification",
        component: Notification,
        meta: {
          title: "Уведомления"
        }
      },
      {
        path: "/sign-bid/:hash",
        name: "sign-bid-by-hash",
      },
      {
        name: "setting-index",
        path: "/settings",
        component: SettingsIndex,
        redirect: {name: "settings-view-profile"},
        meta: {
          title: "Настройки",
          permissions: ["setting"]
        },
        children: [
          {
            path: "/",
            redirect: {name: "settings-view-profile"}
          },
          {
            path: "profile",
            title: "Профиль",
            name: "settings-view-profile",
            component: SettingsProfile
          },
          {
            path: "notifications",
            title: "Уведомления",
            name: "settings-view-notifications",
            component: SettingsNotifications
          },
          {
            path: "security",
            name: "settings-view-security",
            title: "Безопасность",
            component: SecurityPage
          },
        ]
      },
      {
        name: "users-index",
        path: "/users",
        component: UsersList,
        meta: {
          title: "Пользователи"
        }
      },
      {
        name: "user-create",
        path: "/user/create",
        component: UsersCreate,
        meta: {
          auth: true,
          title: "Создание пользователя",
          permissions: ["user.write"]
        }
      },
      {
        name: "users-view",
        path: "/users/:id",
        component: UsersShow,
        meta: {
          auth: true,
          title: "Пользователь",
          permissions: ["user.read"]
        },
        children: [
          {
            path: "/",
            redirect: {name: "users-profile"}
          },
          {
            path: "profile",
            name: "users-profile",
            component: UserProfile
          },
          {
            path: "entity",
            name: "users-entity",
            component: UserEntity
          },
          {
            path: "permissions",
            name: "users-permissions",
            component: UserPermission
          },
          {
            path: "employee",
            name: "users-employee",
            component: UserEmployee
          },
          {
            path: "mail",
            name: "user-mail",
            component: UserMail,
          },
        ]
      },
      {
        name: "roles",
        path: "/roles",
        component: Roles,
        meta: {
          title: "Роли",
          permissions: ["role.read"]
        }
      },
      {
        name: "role-create",
        path: "/roles/create",
        component: SingleRole,
        meta: {
          title: "Создание новой роли",
          permissions: ["role.write"]
        }
      },
      {
        name: "single-role",
        path: "/roles/:id",
        component: SingleRole,
        meta: {
          title: "Редактирование роли",
          permissions: ["role.write"]
        }
      },
      {
        name: "project-properties",
        path: "/project/settings/properties",
        component: Properties,
        meta: {
          title: "Настройки",
          permissions: ["setting"]
        },
      },
      {
        name: "directories",
        path: "/directories",
        component: Directories,
        meta: {
          title: "Справочники",
          permissions: ["directory.read"]
        },
      },
      {
        name: "directory-organizations",
        path: "/directories/organizations",
        component: DirectoryOrganizations,
        meta: {
          title: "Организации",
          parents: ['directories'],
          permissions: ["directory.read"]
        },
      },
      {
        name: "directory-departments",
        path: "/directories/departments",
        component: DirectoryDepartments,
        meta: {
          title: "Отделы",
          parents: ['directories'],
          permissions: ["directory.read"]
        },
      },
      {
        name: "directory-task-types",
        path: "/directories/task-types",
        component: DirectoryTaskTypes,
        meta: {
          title: "Типы задач",
          parents: ['directories'],
          permissions: ["directory.read"]
        },
      },
      {
        name: "directory-documents",
        path: "/directories/documents",
        component: DirectoryDocuments,
        meta: {
          title: "Документы",
          parents: ['directories'],
          permissions: ["directory.read"]
        },
      },
      {
        name: "directory-single-document",
        path: "/directories/documents/:id",
        component: DirectorySingleDocument,
        meta: {
          title: "Документ",
          parents: ['directory-documents'],
          permissions: ["directory.read"]
        },
      },
      {
        name: "directory-new-document",
        path: "/directories/documents/new",
        component: DirectorySingleDocument,
        meta: {
          title: "Документ",
          parents: ['directory-documents'],
          permissions: ["directory.read"]
        },
      },
      {
        name: "activity-user-index",
        path: "/history/activity/user",
        component: ActivityUserIndex,
        meta: {
          title: "Активность пользователей",
          permissions: ["history"]
        }
      },
      {
        name: 'tasks',
        path: '/tasks',
        component: Tasks,
        meta: {
          auth: true,
          title: 'Список задач',
        },
      },
      {
        name: 'task',
        path: '/tasks/:id',
        components: {
          task: Task,
        },
        meta: {
          auth: true,
          title: 'Задача',
        },
      },
      // File Cloud
      {
        name: 'disk',
        path: '/disk',
        component: FileCloud,
        meta: {
          auth: true,
          title: 'Файловое хранилище',
        },
      },
      // File Cloud
      {
        name: 'documents',
        path: '/documents',
        component: Documents,
        meta: {
          auth: true,
          title: 'Документы',
        },
      },
      // CRM
      {
        name: 'crm-deals',
        path: '/crm-deals',
        component: CrmDeals,
        meta: {
          auth: true,
          title: 'Все сделки',
        },
      },
      {
        name: 'crm-deal-board',
        path: '/crm-deal-board/:id',
        component: CrmBoard,
        meta: {
          auth: true,
          title: 'Доска',
        },
      },
      {
        name: 'crm-new-deal',
        path: '/crm-deals/new',
        components: {
          'crm-new-deal': CrmDeal,
        },
        meta: {
          auth: true,
          title: 'Сделка',
        },
      },
      {
        name: 'crm-deal',
        path: '/crm-deals/:id',
        components: {
          'crm-deal': CrmDeal,
        },
        meta: {
          auth: true,
          title: 'Сделка',
        },
      },
      // Мои компании
      {
        name: 'crm-companies',
        path: '/crm-companies',
        component: CrmCompanies,
        meta: {
          auth: true,
          title: 'Мои компании',
        },
      },
      {
        name: 'crm-new-company',
        path: '/crm-companies/new',
        component: CrmCompany,
        meta: {
          auth: true,
          title: 'Моя компания',
        },
      },
      {
        name: 'crm-company',
        path: '/crm-companies/:id',
        component: CrmCompany,
        meta: {
          auth: true,
          title: 'Компания',
        },
      },
      // Брокер
      {
        name: 'broker-companies',
        path: '/broker/companies',
        component: BrokerCompanies,
        meta: {
          auth: true,
          title: 'Организации',
          permissions: ["broker.read"]
        },
      },
      {
        name: 'broker-company',
        redirect: {name: 'broker-company-data'},
        path: '/broker/company/:id',
        component: BrokerCompany,
        meta: {
          auth: true,
          title: 'Данные организации',
          permissions: ["broker.read"]
        },
        children: [
          {
            path: "/",
            redirect: {name: 'broker-company-data'}
          },
          {
            path: "data",
            title: "Основные данные",
            name: 'broker-company-data',
            component: BrokerCompanyData
          },
          {
            path: "balance",
            title: "Финансы",
            name: "broker-company-balance",
            component: BrokerCompanyBalance
          },
          {
            path: "tax",
            title: "Налоги",
            name: "broker-company-tax",
            component: BrokerCompanyTax
          },
          {
            path: "founders",
            title: "Представители компании",
            name: "broker-company-founders",
            component: BrokerCompanyFounders
          },
          {
            path: "licenses",
            title: "Лицензии",
            name: "broker-company-licenses",
            component: BrokerCompanyLicenses
          },
          {
            path: "okved",
            title: "Лицензии",
            name: "broker-company-okved",
            component: BrokerCompanyOkved
          },
          {
            path: "contacts",
            title: "Контакты",
            name: "broker-company-contacts",
            component: BrokerCompanyContacts
          },
          {
            path: "directors",
            title: "Исполнительный орган",
            name: "broker-company-directors",
            component: BrokerCompanyDirectors
          },
          {
            path: "contracts",
            title: "Закупки",
            name: "broker-company-contracts",
            component: BrokerCompanyContracts
          },
          {
            path: "bank-registry",
            title: "БГ и кредиты",
            name: "broker-company-bank-registry",
            component: BrokerCompanyBankRegistry
          },
          {
            path: "msp-supports",
            title: "Сведения из реестра субъектов малого и среднего предпринимательства - получателей поддержки",
            name: "broker-company-msp-supports",
            component: BrokerCompanyMspSupports
          },
          {
            path: "rnp",
            title: "Реестр недобросовестных поставщиков",
            name: "broker-company-rnp",
            component: BrokerCompanyRnp
          },
          {
            path: "legal-cases",
            title: "Арбитражные дела",
            name: "broker-company-legal-cases",
            component: BrokerCompanyLegalCases
          },
          {
            path: "account-suspensions",
            title: "Приостановки по счетам",
            name: "broker-company-account-suspensions",
            component: BrokerCompanyAccountSuspensions
          },
          {
            path: "federal-messages",
            title: "Сообщения Федресурса",
            name: "broker-company-federal-messages",
            component: BrokerCompanyFederalMessages
          },
          {
            path: "events",
            title: "История изменений",
            name: "broker-company-events",
            component: BrokerCompanyEvents
          },
          {
            path: "seller",
            title: "Селлер",
            name: "broker-company-seller",
            component: BrokerCompanySeller
          },
          {
            path: "scoring",
            title: "Скоринг",
            name: "broker-company-scoring",
            component: BrokerCompanyScoring
          },
        ]
      },
      {
        name: "broker-winners",
        path: "/broker/winners",
        component: BrokerWinners,
        meta: {
          auth: true,
          title: "Победители",
          permissions: ["broker.read"]
        }
      },
      {
        name: 'broker-winner',
        redirect: {name: 'broker-winner-data'},
        path: '/broker/winner/:id',
        component: BrokerWinner,
        meta: {
          auth: true,
          title: 'Данные по победе',
          permissions: ["broker.read"]
        },
        children: [
          {
            path: "/",
            redirect: {name: 'broker-winner-data'}
          },
          {
            path: "data",
            title: "Основные данные",
            name: 'broker-winner-data',
            component: BrokerWinner
          },
        ]
      },
      // Аналитика
      {
        name: "analytics",
        path: "/analytics",
        component: Analytics,
        meta: {
          title: "Аналитика",
          permissions: ["analytic.read"]
        },
      },
      {
        name: "analytics-created-bids",
        path: "/analytics/created-bids",
        component: AnalyticsCreatedBids,
        meta: {
          title: "Созданные заявки",
          parents: ['analytics'],
          permissions: ["analytic.read"]
        },
      },
      {
        name: "analytics-issued-bg",
        path: "/analytics/issued-bg",
        component: AnalyticsIssuedBg,
        meta: {
          title: "Выданные гарантии",
          parents: ['analytics'],
          permissions: ["analytic.read"]
        },
      },
      {
        name: "analytics-advertising-traffic",
        path: "/analytics/advertising-traffic",
        component: AnalyticsAdvertisingTraffic,
        meta: {
          title: "Рекламный трафик",
          parents: ['analytics'],
          permissions: ["analytic.read"]
        },
      },
      {
        name: "analytics-pl",
        path: "/analytics/pl",
        component: AnalyticsPL,
        meta: {
          title: "P&L",
          parents: ['analytics'],
          permissions: ["analytic.read"]
        },
      },
      {
        name: "analytics-revenue",
        path: "/analytics/revenue",
        component: AnalyticsRevenue,
        meta: {
          title: "Еженедельный отчет по выручке",
          parents: ['analytics'],
          permissions: ["analytic.read"]
        },
      },
      {
        name: "consolidated-banks",
        path: "/analytics/consolidated-banks",
        component: ConsolidatedBanks,
        meta: {
          title: "Сводный отчет по банкам",
          parents: ['analytics'],
          permissions: ["analytic.read"]
        },
      },
      {
        name: "internship-effectiveness",
        path: "/analytics/internship-effectiveness",
        component: InternshipEffectiveness,
        meta: {
          title: "Эффективность стажировки",
          parents: ['analytics'],
          permissions: ["analytic.read"]
        },
      },
      {
        name: "monitoring-task-execution-time",
        path: "/analytics/monitoring-task-execution-time",
        component: MonitoringTaskExecutionTime,
        meta: {
          title: "Мониторинг времени выполнения задач",
          parents: ['analytics'],
          permissions: ["analytic.read"]
        },
      },
      {
        name: "monitoring-closed-task",
        path: "/analytics/monitoring-closed-task",
        component: MonitoringClosedTask,
        meta: {
          title: "Контроль закрытых аналитиком задач",
          parents: ['analytics'],
          permissions: ["analytic.read"]
        },
      },
      {
        name: "plan-fact",
        path: "/analytics/plan-fact",
        component: PlanFact,
        meta: {
          title: "План/факт",
          parents: ['analytics'],
          permissions: ["analytic.read"]
        },
      },
      {
        name: "production-standard-hours",
        path: "/analytics/production-standard-hours",
        component: ProductionStandardHours,
        meta: {
          title: "Выработка нормы часов за месяц",
          parents: ['analytics'],
          permissions: ["analytic.read"]
        },
      },
      {
        name: "task-efficiency",
        path: "/analytics/task-efficiency",
        component: TaskEfficiency,
        meta: {
          title: "Эффективность задач, поставленных ОП в ОА",
          parents: ['analytics'],
          permissions: ["analytic.read"]
        },
      },

      {
        path: "/error/session-already-exists",
        component: ErrorSessionAlreadyExists,
        name: "session-already-exists",
        meta: {
          title: "Вы уже авторизованы"
        }
      },
      {
        path: "/error/403",
        component: Error403,
        name: "error403",
        meta: {
          title: "Доступ запрещен"
        }
      },
      {
        path: "*",
        component: Error404,
        name: "error404",
        meta: {
          title: "Страница не найдена"
        }
      },
    ]
  })
;

const middlewareHandle = (to, from, next) => {
  router.app.$store.commit('setPreviousPage', from)

  if (to.meta.middleware) {
    if (to.meta.middleware()) {
      next();
    } else {
      next({name: "index"});
    }
  } else {
    next();
  }
}

router.beforeEach(async (to, from, next) => {

  if (!Store.getters["user/type"]) {
    Store.watch(
      state => state.user.type,
      () => {
        middlewareHandle(to, from, next);
      }
    );
  } else {
    middlewareHandle(to, from, next);
  }

});

export default router;
