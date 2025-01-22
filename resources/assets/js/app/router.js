import Vue from "vue";
import Router from "vue-router";
import Store from "./store/store";

Vue.use(Router);


let Error403 = () => import("@app/modules/Base/Errors/Error403.vue");
let Error404 = () => import("@app/modules/Base/Errors/Error404.vue");
let ErrorSessionAlreadyExists = () => import("@app/modules/Base/Errors/ErrorSessionAlreadyExists.vue");
let Notification = () => import ('@app/modules/Base/Notification/Index.vue');
let SearchResultIndex = () => import ('@app/modules/Base/Search/ResultIndex.vue');
let Contacts = () => import ('@app/modules/Base/Contacts/Index.vue');
let NewsShow = () => import ('@app/modules/Base/News/Show/Index.vue');
let IndexPage = () => import ('@app/Page/Index/Index.vue');

let BidListIndex = () => import ('@app/Page/Bid/List/Index.vue');
let ManagerBidListIndex = () => import ('@app/Page/Bid/ManagerBidList/Index.vue');

let SettingsIndex = () => import ('@app/Page/Settings/Index.vue');
let SettingsProfile = () => import ('@app/Page/Settings/SubPage/Profile.vue');
let SettingsNotifications = () => import ('@app/Page/Settings/SubPage/Notifications.vue');
let EntitySettingsFactory = () => import ('@app/Page/Settings/SubPage/EntitySettingsFactory.vue');
let SecurityPage = () => import ('@app/Page/Settings/SubPage/SecurityPage.vue');

let NewsIndex = () => import ('@app/Page/News/Index.vue');
let NewsCreate = () => import ('@app/Page/News/Create/Index.vue');
let NewsUpdate = () => import ('@app/Page/News/Update/Index.vue');
let UsersCreate = () => import ('@app/Page/Users/Create/Index.vue');
let UsersList = () => import ('@app/Page/Users/List/Index.vue');
let UsersShow = () => import ('@app/Page/Users/Show/Index.vue');
let Roles = () => import ('@app/Page/Roles/Roles.vue');
let SingleRole = () => import ('@app/Page/Roles/SingleRole.vue');
let UsersShowProfile = () => import ('@app/Page/Users/Show/Pages/Profile/Profile.vue');
let UsersShowPermission = () => import ('@app/Page/Users/Show/Pages/Permissions/Permission.vue');
let UsersShowEmployee = () => import ('@app/Page/Users/Show/Pages/Employee/Employee.vue');
let SelectNewProduct = () => import ('@app/Page/Bid/SelectProduct/SelectNewProduct.vue');
let CreateBg = () => import ('@app/Page/Bid/Create/CreateBg/CreateBg.vue');
let CreateBgClassic = () => import ('@app/Page/Bid/Create/CreateBg/Classic/CreateBg.vue');
let CreateBgCommercial = () => import ('@app/Page/Bid/Create/CreateBg/Commercial/CreateBg.vue');
let CreateBgCorp = () => import ('@app/Page/Bid/Create/CreateBg/Corp/CreateBg.vue');
let CreateCredit = () => import ('@app/Page/Bid/Create/CreateCredit/CreateCredit.vue');
let CreateCreditBank = () => import ('@app/Page/Bid/Create/CreateCredit/CreditBank/CreateCredit.vue');
let CreateCreditForFundsRefill = () => import ('@app/Page/Bid/Create/CreateCredit/CreditForFundsRefill/CreateCredit.vue');
let CreateCorporateCredit = () => import ('@app/Page/Bid/Create/CreateCredit/CorporateCredit/CreateCredit.vue');
let CreateLeasing = () => import ('@app/Page/Bid/Create/CreateCredit/Leasing/CreateCredit.vue');
let CreateCraudCredit = () => import ('@app/Page/Bid/Create/CreateCredit/CraudCredit/CreateCredit.vue');
let EntitiesIndex = () => import ('@app/modules/Base/Entities/Index.vue');
let EntityDetails = () => import ('@app/modules/Base/Entities/EntityDashboard/Index.vue');
const Properties = () => import('@app/Page/ProjectSettings/Properties/Index.vue')
const Directories = () => import('@app/Page/Directories/Directories')
const DirectoryOrganizations = () => import('@app/Page/Directories/Organizations')
const DirectoryDepartments = () => import('@app/Page/Directories/Departments')
const DirectoryTaskTypes = () => import('@app/Page/Directories/TaskTypes')

let AgentsActShowActs = () => import("@app/Page/AgentAct/Index.vue");
let AdminAgentsActShowActs = () => import("@app/Page/Admin/AgentActs/List/Index.vue");

const ClientBidIndex = () => import("@app/modules/Client/Bid/New/ClientBidIndex.vue");
const ClientQuestionnaire = () => import("@app/modules/Client/Bid/New/Questionnaire/ClientQuestionnaire.vue");
const ClientBalances = () => import("@app/modules/Client/Bid/New/Balances/ClientBalances.vue");
const ClientDocuments = () => import("@app/modules/Client/Bid/New/Documents/ClientDocuments/ClientDocuments.vue");
const ClientOffer = () => import("@app/modules/Client/Bid/New/Offer/Offer.vue");
const ClientDiscussions = () => import('@app/modules/Client/Bid/New/Discussions/Discussions.vue');
const BidControlPanel = () => import('@app/modules/Client/Bid/New/ControlPanel/ControlPanel.vue');
let BidComments = () => import ('@app/modules/Client/Bid/View/Comments/Index.vue');

// MANAGER BID
const ManagerBidIndex = () => import("@app/Page/Bid/Show/Manager/Index/ManagerBidIndex.vue");
const ManagerBidQuestionnaire = () => import("@app/Page/Bid/Show/Manager/Questionnaire/ClientQuestionnaire.vue");
const ManagerBidBalances = () => import("@app/Page/Bid/Show/Manager/Balances/ClientBalances.vue");
const ManagerBidDocuments = () => import("@app/Page/Bid/Show/Manager/Documents/ClientDocuments/ClientDocuments.vue");
const ManagerBidDiscussions = () => import('@app/Page/Bid/Show/Manager/Discussions/Discussions.vue');
const ManagerBidControlPanel = () => import('@app/Page/Bid/Show/Manager/ControlPanel/ControlPanel.vue');
const ManagerBidScoring = () => import("@app/Page/Bid/Show/Manager/Scoring/Index.vue");
let ManagerBidComments = () => import ('@app/modules/Client/Bid/View/Comments/Index.vue');
// END MANAGER BID


const ArticleShow = () => import('@app/modules/Base/Article/Article.vue');
const BanksDocuments = () => import('@app/modules/Base/BanksDocuments/Index.vue');
const BanksConditions = () => import('@app/modules/Base/BanksConditions/Index.vue');
const ClientSuccessSigning = () => import('@app/modules/Client/Bid/SinglePage/SuccessSigning.vue');

const MyClientsIndex = () => import('@app/modules/Client/MyClients/Index.vue');
const MyClientsForm = () => import('@app/modules/Client/MyClients/Form.vue');
const ActivityUserIndex = () => import('@app/Page/History/Activity/User/Index.vue');
const ClientHistoryBid = () => import('@app/modules/Client/Bid/New/History/Index.vue');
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

const router = new Router({
    mode: "history",
    base: 'app',
    routes: [
      {
        name: "client-success-signing",
        path: "/client/success-signing",
        component: ClientSuccessSigning,
        meta: {
          title: "Успешно подписано!"
        }
      },
      {
        name: "news-view",
        path: "/news/:id",
        component: NewsShow,
        props: true,
      },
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
        name: "search-index",
        path: "/search",
        component: SearchResultIndex,
        meta: {
          title: "Результат поиска"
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
        name: "bid-list",
        path: "/bids",
        component: BidListIndex,
        meta: {
          title: "Заявки",
        },
      },
      {
        name: "manager-bid-list",
        path: "/manager/bids",
        component: ManagerBidListIndex,
        meta: {
          title: "Заявки",
        }
      },

      {
        path: "/manager/bids/:id",
        name: "manager-bid-index",
        component: ManagerBidIndex,
        meta: {
          isManualRedirect: true,
          isBidSubPage: true,
        },
        children: [
          {
            path: "history",
            name: "manager-bid-history",
            component: ClientHistoryBid,
            meta: {
              auth: true,
              title: "История заявки",
              isBidSubPage: true,
            }
          },
          {
            path: "questionnaire",
            name: "manager-bid",
            component: ManagerBidQuestionnaire,
            meta: {
              title: 'Анкета',
              isBidSubPage: true,
            },
          },
          {
            path: "balances",
            name: "manager-bid-balances",
            component: ManagerBidBalances,
            meta: {
              title: 'Балансы',
              isBidSubPage: true,
            },
          },
          {
            path: "documents",
            name: "manager-bid-documents",
            component: ManagerBidDocuments,
            meta: {
              title: 'Документы',
              isBidSubPage: true,
            },
          },
          {
            path: "discussions",
            name: "manager-bid-discussions",
            component: ManagerBidDiscussions,
            meta: {
              title: 'Чат',
              isBidSubPage: true,
            },
          },
          {
            path: "comment",
            name: "bid-manager-comment",
            component: ManagerBidComments,
            meta: {
              title: "Комментарий Заявки",
              isBidSubPage: true,
            }
          },
          {
            path: "scoring",
            name: "bid-manager-scoring",
            component: ManagerBidScoring,
            meta: {
              title: "Комментарий Заявки",
              isBidSubPage: true,
            }
          },
          {
            path: "control-panel",
            name: "bid-control-panel",
            component: ManagerBidControlPanel,
            meta: {
              title: "Панель управления",
              isBidSubPage: true,
            }
          },
        ]
      },

      {
        path: "/bids/:id",
        name: "client-bid-index-new",
        component: ClientBidIndex,
        meta: {
          isManualRedirect: true,
          isBidSubPage: true,
        },
        children: [
          {
            path: "history",
            name: "bid-history-new",
            component: ClientHistoryBid,
            meta: {
              auth: true,
              title: "История заявки",
              isBidSubPage: true,
            }
          },
          {
            path: "questionnaire",
            name: "client-bid-new",
            component: ClientQuestionnaire,
            meta: {
              title: 'Анкета',
              isBidSubPage: true,
            },
          },
          {
            path: "balances",
            name: "client-bid-new-balances",
            component: ClientBalances,
            meta: {
              title: 'Балансы',
              isBidSubPage: true,
            },
          },
          {
            path: "documents",
            name: "client-bid-new-documents",
            component: ClientDocuments,
            meta: {
              title: 'Документы',
              isBidSubPage: true,
            },
          },
          {
            path: "offer",
            name: "client-bid-new-offer",
            component: ClientOffer,
            meta: {
              title: 'Выпуск',
              isBidSubPage: true,
            },
          },
          {
            path: "discussions",
            name: "client-bid-new-discussions",
            component: ClientDiscussions,
            meta: {
              title: 'Чат',
              isBidSubPage: true,
            },
          },
          {
            path: "comment",
            name: "bid-comment",
            component: BidComments,
            meta: {
              title: "Комментарий Заявки",
              isBidSubPage: true,
            }
          },
          {
            path: "control-panel",
            name: "bid-control-panel",
            component: BidControlPanel,
            meta: {
              userTypes: ["admin"],
              title: "Панель управления",
              isBidSubPage: true,
            }
          },
        ]
      },

      {
        name: "create-bid",
        path: "/products/new",
        component: SelectNewProduct,
        meta: {
          userTypes: ["entity", "agent", "sub_agent"],
          title: "Выбор продукта"
        }
      },
      {
        name: "create-bid-bg",
        path: "/products/new/bg",
        component: CreateBg,
        meta: {
          title: "Создание заявки"
        }
      },
      {
        name: "create-bid-bg-classic",
        path: "/products/new/bg/classic",
        component: CreateBgClassic,
        meta: {
          title: "Создание заявки на БГ"
        }
      },
      {
        name: "create-bid-bg-commercial",
        path: "/products/new/bg/commercial",
        component: CreateBgCommercial,
        meta: {
          title: "Создание заявки на КБГ"
        }
      },
      {
        name: "create-bid-bg-corp",
        path: "/products/new/bg/corp",
        component: CreateBgCorp,
        meta: {
          title: "Создание заявки на КБГ"
        }
      },
      {
        name: "create-bid-credit",
        path: "/products/new/credit",
        component: CreateCredit,
        meta: {
          title: "Создание заявки"
        }
      },
      {
        name: "create-credit-bank",
        path: "/products/new/credit/bank",
        component: CreateCreditBank,
        meta: {
          title: "Создание заявки на КИК"
        }
      },
      {
        name: "create-credit-for-funds-refill",
        path: "/products/new/credit/funds-refill",
        component: CreateCreditForFundsRefill,
        meta: {
          title: "Создание заявки на КОС"
        }
      },
      {
        name: "create-corporate-credit",
        path: "/products/new/credit/corporate",
        component: CreateCorporateCredit,
        meta: {
          title: "Создание заявки на корпоративный кредит"
        }
      },
      {
        name: "create-leasing",
        path: "/products/new/credit/leasing",
        component: CreateLeasing,
        meta: {
          title: "Создание заявки на лизинг"
        }
      },
      {
        name: "create-craud-credit",
        path: "/products/new/credit/craud",
        component: CreateCraudCredit,
        meta: {
          title: "Создание заявки на КраудКредит"
        }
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
            path: "entity",
            title: "Организация",
            name: "settings-view-entity",
            component: EntitySettingsFactory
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
        path: "/acts",
        name: "agent-act-index",
        component: AgentsActShowActs,
        meta: {
          title: "Акты",
          userTypes: ["agent"]
        }
      },
      {
        path: "/agents/acts",
        name: "admin-agent-act-index",
        component: AdminAgentsActShowActs,
        meta: {
          title: "Акты",
          userTypes: ["agent"]
        }
      },
      {
        name: "entities",
        path: "/entity",
        component: EntitiesIndex,
        meta: {
          title: "Клиенты"
        }
      },
      {
        name: "entity",
        path: "/entity/:id",
        component: EntityDetails,
        meta: {
          title: "Клиенты"
        },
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
            redirect: {name: "users-view-profile"}
          },
          {
            path: "profile",
            name: "users-view-profile",
            component: UsersShowProfile
          },
          {
            path: "permissions",
            name: "users-view-permissions",
            component: UsersShowPermission
          },
          {
            path: "employee",
            name: "users-view-employee",
            component: UsersShowEmployee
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
        name: 'news-index',
        path: '/news',
        component: NewsIndex,
        meta: {
          title: 'Новости',
        },
      },
      {
        name: 'news-create',
        path: '/news/create',
        component: NewsCreate,
        meta: {
          title: 'Создание новости',
        },
      },
      {
        name: 'news-update',
        path: '/news/:id',
        component: NewsUpdate,
        meta: {
          title: 'Редактирование новости',
        },
      },
      {
        name: "contacts",
        path: "/contacts",
        component: Contacts,
        meta: {
          title: "Контакты"
        }
      },
      {
        name: 'banks-documents',
        path: '/banks/documents',
        component: BanksDocuments,
        meta: {
          title: 'Документы банков',
        },
      },
      {
        name: 'banks-conditions',
        path: '/banks/conditions',
        component: BanksConditions,
        meta: {
          userTypes: ["entity", "agent", "admin"],
          title: 'Условия банков',
        },
      },
      {
        path: "/articles/:id",
        component: ArticleShow,
        name: "articles-show",
        meta: {
          title: "Новость"
        }
      },
      {
        name: 'my-clients-index',
        path: '/clients',
        component: MyClientsIndex,
        meta: {
          title: 'Мои клиенты',
        },
      },
      {
        name: 'my-clients-create',
        path: '/clients/create',
        component: MyClientsForm,
        meta: {
          title: 'Мои клиенты - Добавить клиента',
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
        name: 'my-clients-edit',
        path: '/clients/edit',
        component: MyClientsForm,
        meta: {
          title: 'Мои клиенты - Редактировать черновик',
        },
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
