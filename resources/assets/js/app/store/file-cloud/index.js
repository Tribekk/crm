import FileCloudService from "../../../api/FileCloud/FileCloudService"

const getDefaultState = () => {
  return {
    department: null,
    user: null,
    company: null,
    folder: null,
    sort: {
      sortBy: 'name',
      direction: 'asc',
    },
    files: [],
    fileBuffer: [],
    companyBuffer: null,
    isLoading: false,
  }
}

const state = getDefaultState()

export default {
  namespaced: true,
  state: state,
  getters: {
    department: state => state.department,
    user: state => state.user,
    company: state => state.company,
    folder: state => state.folder,
    sort: state => state.sort,
    folderId: state => !!state.folder ? state.folder.id : null,
    files: state => state.files,
    fileBuffer: state => state.fileBuffer,
    companyBuffer: state => state.companyBuffer,
    isEmptyFileBuffer: state => state.fileBuffer.length === 0,
    isEmptyCompanyBuffer: state => state.companyBuffer === null,
    isRootDirectory: state => !state.department,
    isDepartmentDirectory: state => !!state.department && !state.user,
    isUserDirectory: state => !!state.user && !state.company,
    isCompanyDirectory: state => !!state.company && !state.folder,
    isCompanyFolderDirectory: state => !!state.folder,
    isLoading: state => state.isLoading,
    currentDirectory: state => {
      if (!!state.department && !state.user) {
        return `${state.department}`;
      }
      if (!!state.user && !state.company) {
        return `${state.department.id}/${state.user.id}`;
      }
      if (!!state.company && !state.folder) {
        return `${state.department.id}/${state.user.id}/${state.company.id}`;
      }
      if (!!state.folder) {
        return `${state.department.id}/${state.user.id}/${state.company.id}/${state.folder.id}`;
      }
      return '/';
    },
  },
  mutations: {
    setRoot: (state) => {
      state.department = null;
      state.user = null;
      state.company = null;
      state.folder = null;
    },
    setDepartment: (state, payload) => {
      state.department = payload;
      state.user = null;
      state.company = null;
      state.folder = null;
    },
    setUser: (state, payload) => {
      state.user = payload;
      state.company = null;
      state.folder = null;
    },
    setCompany: (state, payload) => {
      state.company = payload;
      state.folder = null;
    },
    setFolder: (state, payload) => {
      state.folder = payload;
    },
    setSortBy: (state, payload) => {
      state.sort.sortBy = payload;
    },
    setSortDirection: (state, payload) => {
      state.sort.direction = payload;
    },
    fillFiles: (state, payload) => {
      state.files = payload;
    },
    fillFileBuffer: (state, payload) => {
      state.fileBuffer = payload
      state.companyBuffer = null
    },
    fillCompanyBuffer: (state, payload) => {
      state.companyBuffer = payload
      state.fileBuffer = []
    },
  },
  actions: {
    loadFiles({commit, getters}) {
      if (!!state.folder) {
        return FileCloudService.getList(
          state.sort,
          state.department.id,
          state.user.id,
          state.company.id,
          getters.folderId
        ).then(list => commit('fillFiles', list ?? []));
      }
      if (!!state.company) {
        return FileCloudService.getList(
          state.sort,
          state.department.id,
          state.user.id,
          state.company.id).then(list => commit('fillFiles', list ?? []));
      }
      if (!!state.user) {
        return FileCloudService.getList(
          state.sort,
          state.department.id,
          state.user.id).then(list => commit('fillFiles', list ?? []));
      }
      if (!!state.department) {
        return FileCloudService.getList(
          state.sort,
          state.department.id).then(list => commit('fillFiles', list ?? []));
      }
      return FileCloudService.getList(state.sort).then(list => commit('fillFiles', list ?? []));
    },
    selectRoot: ({commit, dispatch}) => {
      commit('setRoot');
      dispatch('loadFiles');
    },
    selectDepartment: ({commit, dispatch}, department) => {
      commit('setDepartment', department);
      dispatch('loadFiles');
    },
    selectUser: ({commit, dispatch}, user) => {
      commit('setUser', user);
      dispatch('loadFiles');
    },
    selectCompany: ({commit, dispatch}, company) => {
      commit('setCompany', company);
      dispatch('loadFiles');
    },
    selectFolder: ({commit, dispatch}, folder) => {
      commit('setFolder', folder);
      dispatch('loadFiles');
    },
    createCompany: ({commit, dispatch}, company) => {
      FileCloudService.createCompanyFolder(
        state.department.id,
        state.user.id,
        company.id
      ).then(() => dispatch('loadFiles'));
    },
    createFolder: ({commit, dispatch, getters}, company) => {
      FileCloudService.createFolder(
        state.department.id,
        state.user.id,
        state.company.id,
        getters.folderId
      ).then(() => dispatch('loadFiles')).catch(error => {
        console.error(error.response.data.message)
      })
    },
    uploadFile: ({commit, dispatch, getters}, file) => {
      FileCloudService.upload(
        state.department.id,
        state.user.id,
        state.company.id,
        getters.folderId,
        file
      ).then(() => dispatch('loadFiles'));
    },
    uploadFiles: async ({commit, dispatch, getters}, files) => {
      for (let i = 0; i < files.length; i++) {
        await FileCloudService.upload(
          state.department.id,
          state.user.id,
          state.company.id,
          getters.folderId,
          files[i]
        ).then();
      }
      dispatch('loadFiles');
    },
    downloadFile: ({commit, dispatch, getters}, file) => {
      return FileCloudService.download(
        state.department.id,
        state.user.id,
        state.company.id,
        getters.folderId,
        file
      );
    },
    deleteFile: async ({commit, dispatch, getters}, file) => {
      await FileCloudService.delete(
        state.department.id,
        state.user.id,
        state.company.id,
        getters.folderId,
        file
      );
      dispatch('loadFiles');
    },
    deleteFiles: async ({commit, dispatch, getters}, files) => {
      for (let i = 0; i < files.length; i++) {
        await FileCloudService.delete(
          state.department.id,
          state.user.id,
          state.company.id,
          getters.folderId,
          files[i]
        );
      }
      dispatch('loadFiles');
    },
    renameFile: async ({commit, dispatch, getters}, data) => {
      await FileCloudService.rename(
        state.department.id,
        state.user.id,
        state.company.id,
        getters.folderId,
        data.file,
        data.name,
      );
      dispatch('loadFiles');
    },
    copyFiles: async ({commit, dispatch}, data) => {
      await FileCloudService.copyFiles(
        data.files,
        data.companyDirectory
      );
    },
    copyDirectory: async ({commit, dispatch}, data) => {
      await FileCloudService.copyDirectory(
        data.companyDirectory,
        data.userDirectory
      );
    },
  }
}
